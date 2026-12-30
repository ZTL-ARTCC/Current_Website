<?php

namespace Tests\Feature;

use App\TrainingTicket;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ConsoleUploadTrainingTicketsTest extends TestCase {
    use DatabaseTransactions;

    private const STUDENT = 99000001;
    private const OBSERVER = 99000002;
    private const INSTRUCTOR = 99000003;

    protected function setUp(): void {
        parent::setUp();
        config(['vatusa.base' => 'https://vatusa.test', 'vatusa.api_key' => 'secret-key']);
        Http::preventStrayRequests();
        Log::spy();
        TrainingTicket::query()->delete();

        foreach ([self::STUDENT => 3, self::OBSERVER => 1, self::INSTRUCTOR => 8] as $cid => $rating) {
            (new User)->forceFill([
                'id' => $cid, 'fname' => 'Test', 'lname' => 'User', 'email' => $cid . '@example.com',
                'rating_id' => $rating, 'visitor' => 0, 'status' => 1
            ])->save();
        }
    }

    private function ticket(array $attributes = []): TrainingTicket {
        $ticket = (new TrainingTicket)->forceFill($attributes + [
            'controller_id' => self::STUDENT, 'trainer_id' => self::INSTRUCTOR, 'position' => 113, 'session_id' => 200,
            'type' => 12, 'date' => '12/01/2026', 'start_date' => '2026-12-01', 'start_time' => '19:30',
            'end_time' => '20:30', 'duration' => '01:00', 'comments' => '<p>Good work</p>', 'cert' => 0,
            'draft' => false, 'vatusa_upload_status' => 0
        ]);
        $ticket->save();
        return $ticket;
    }

    private function fakeVatusa(array $existing = [], $post = null): void {
        Http::fake([
            '*/training/records*' => Http::response(['data' => $existing, 'testing' => false]),
            '*/training/record?*' => $post ?? Http::response(['data' => ['status' => 'OK', 'id' => 1], 'testing' => false])
        ]);
    }

    private function upload(): void {
        $this->artisan('VATUSATrainingTickets:UploadPending')->assertSuccessful();
    }

    private function posts(): array {
        return Http::recorded(fn (Request $r) => $r->method() === 'POST')->map(fn ($pair) => $pair[0]->data())->values()->all();
    }

    private function assertUploaded(bool $expected, TrainingTicket $ticket): void {
        $this->assertSame($expected, $ticket->refresh()->is_vatusa_synced);
    }

    #[Test]
    public function it_uploads_a_pending_ticket_once(): void {
        $this->fakeVatusa();
        $ticket = $this->ticket();
        $this->upload();
        $this->upload();

        $this->assertUploaded(true, $ticket);
        $this->assertCount(1, $this->posts());
        $this->assertSame('2026-12-01 19:30', $this->posts()[0]['session_date']);
        $this->assertSame('ATL_TWR', $this->posts()[0]['position']);
    }

    #[Test]
    public function it_does_not_resend_a_ticket_vatusa_already_has(): void {
        $this->fakeVatusa([[
            'instructor_id' => self::INSTRUCTOR, 'position' => 'ATL_TWR', 'session_date' => '2026-12-01T19:30:00+00:00'
        ]]);
        $existing = $this->ticket();
        $later = $this->ticket(['start_time' => '21:00']);
        $this->upload();

        $this->assertUploaded(true, $existing);
        $this->assertUploaded(true, $later);
        $this->assertCount(1, $this->posts());
        $this->assertSame('2026-12-01 21:00', $this->posts()[0]['session_date']);
    }

    #[Test]
    public function it_does_not_send_when_existing_records_cannot_be_checked(): void {
        Http::fake(['*/training/records*' => Http::response('', 502)]);
        $ticket = $this->ticket();
        $this->upload();

        $this->assertUploaded(false, $ticket);
        $this->assertCount(0, $this->posts());
    }

    #[Test]
    public function it_keeps_a_ticket_pending_when_vatusa_returns_an_error_with_status_200(): void {
        $this->fakeVatusa([], Http::response(['data' => ['status' => 'error', 'msg' => 'Unable to save record.']]));
        $ticket = $this->ticket();
        $this->upload();

        $this->assertUploaded(false, $ticket);
        Log::shouldHaveReceived('warning')->once()->withArgs(fn ($m) => str_contains($m, "{$ticket->id} ") && str_contains($m, 'Unable to save record.'));
    }

    #[Test]
    public function it_continues_after_a_connection_error_without_logging_the_api_key(): void {
        $attempt = 0;
        $this->fakeVatusa([], function () use (&$attempt) {
            if (++$attempt === 1) {
                throw new ConnectionException('Timed out for https://vatusa.test/?apikey=secret-key');
            }
            return Http::response(['data' => ['status' => 'OK', 'id' => 1]]);
        });
        $failed = $this->ticket();
        $next = $this->ticket(['start_time' => '21:00']);
        $this->upload();

        $this->assertUploaded(false, $failed);
        $this->assertUploaded(true, $next);
        Log::shouldHaveReceived('warning')->once()->withArgs(fn ($m) => str_contains($m, 'Timed out') && !str_contains($m, 'secret-key'));
    }

    #[Test]
    public function it_sends_a_placeholder_for_blank_comments(): void {
        $this->fakeVatusa();
        $this->ticket(['comments' => null]);
        $this->upload();

        $this->assertSame('No comments provided', $this->posts()[0]['notes']);
    }

    #[Test]
    public function it_only_sends_s1_promotions_as_a_passed_ots(): void {
        $this->fakeVatusa();
        $this->ticket(['cert' => 1]);
        $this->ticket(['cert' => 1, 'controller_id' => self::OBSERVER, 'position' => 105]);
        $this->upload();

        $this->assertSame([0, 1], array_column($this->posts(), 'ots_status'));
    }

    #[Test]
    public function it_leaves_unmapped_categories_and_drafts_pending(): void {
        $this->fakeVatusa();
        $mentor = $this->ticket(['position' => 125]);
        $draft = $this->ticket(['draft' => true]);
        $this->upload();

        $this->assertUploaded(false, $mentor);
        $this->assertUploaded(false, $draft);
        Http::assertNothingSent();
    }

    #[Test]
    public function it_does_nothing_while_another_upload_is_running(): void {
        $this->fakeVatusa();
        $ticket = $this->ticket();
        config(['database.connections.other' => config('database.connections.' . config('database.default'))]);
        $lock = 'vatusa-tickets:' . DB::getDatabaseName();
        $this->assertEquals(1, DB::connection('other')->scalar('SELECT GET_LOCK(?, 0)', [$lock]));

        $this->upload();
        $this->assertUploaded(false, $ticket);
        Http::assertNothingSent();

        DB::connection('other')->scalar('SELECT RELEASE_LOCK(?)', [$lock]);
        $this->upload();
        $this->assertUploaded(true, $ticket);
    }
}
