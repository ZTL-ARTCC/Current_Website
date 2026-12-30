<?php

namespace App\Console\Commands;

use App\TrainingTicket;
use App\User;
use Illuminate\Console\Command;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class UploadTrainingTickets extends Command {
    private const LOCK_WAIT_SECONDS = 5;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'VATUSATrainingTickets:UploadPending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Upload pending training tickets to VATUSA';

    /**
     * Execute the console command.
     */
    public function handle(): int {
        $lock = substr('vatusa-tickets:' . DB::getDatabaseName(), 0, 64);
        if (DB::scalar('SELECT GET_LOCK(?, ?)', [$lock, self::LOCK_WAIT_SECONDS]) != 1) {
            $this->info('Another upload is already running.');
            return self::SUCCESS;
        }

        try {
            $this->uploadPending();
        } finally {
            DB::scalar('SELECT RELEASE_LOCK(?)', [$lock]);
        }

        return self::SUCCESS;
    }

    private function uploadPending(): void {
        $tickets = TrainingTicket::where('vatusa_upload_status', TrainingTicket::$VATUSA_UPLOAD_STATUS["PENDING"])
            ->where('draft', false)
            ->get();
        $unmapped = [];

        foreach ($tickets as $ticket) {
            $position = $this->vatusaizePosition($ticket);
            if (is_null($position)) {
                $unmapped[] = $ticket->id;
                continue;
            }

            try {
                $error = $this->upload($ticket, $position);
            } catch (\Throwable $e) {
                // Error message can contain the API key
                $error = str_replace((string) config('vatusa.api_key'), '[redacted]', $e->getMessage());
            }

            if (is_null($error)) {
                $ticket->vatusa_upload_status = TrainingTicket::$VATUSA_UPLOAD_STATUS["UPLOADED"];
                $ticket->save();
            } else {
                Log::warning("Training ticket {$ticket->id} was not uploaded to VATUSA: {$error}");
            }
        }

        if ($unmapped) {
            Log::warning('Training tickets left pending, category has no VATUSA position: ' . implode(', ', $unmapped));
        }
    }

    private function upload(TrainingTicket $ticket, string $position): ?string {
        $session_date = date_create($ticket->date . ' ' . $ticket->start_time)->format('Y-m-d H:i');
        $url = config('vatusa.base') . '/v2/user/' . $ticket->controller_id . '/training/record';

        $existing = $this->client()->get($url . 's');
        if (!$existing->successful() || !is_array($existing->json('data'))) {
            return 'could not check existing records, ' . $this->describe($existing);
        }
        foreach ($existing->json('data') as $record) {
            if ($record['instructor_id'] == $ticket->trainer_id
                && $record['position'] === $position
                && str_replace('T', ' ', substr($record['session_date'], 0, 16)) === $session_date) {
                return null;
            }
        }

        $response = $this->client()->asForm()->post($url, [
            'instructor_id' => $ticket->trainer_id,
            'session_date' => $session_date,
            'position' => $position,
            'duration' => $ticket->duration,
            'notes' => trim((string) $ticket->comments) ?: 'No comments provided',
            'movements' => $ticket->movements,
            'score' => $ticket->score,
            'location' => 1,
            'ots_status' => $this->isS1Promotion($ticket) ? 1 : 0 // We do not implement 2 = fail or 3 = recommended
        ]);

        // VATUSA returns some errors as a 200
        return $response->successful() && $response->json('data.status') === 'OK' ? null : $this->describe($response);
    }

    private function client(): PendingRequest {
        return Http::connectTimeout(10)->timeout(30)->withQueryParameters(['apikey' => config('vatusa.api_key')]);
    }

    private function describe($response): string {
        $message = $response->json('data.msg');
        return 'HTTP ' . $response->status() . (is_string($message) ? ': ' . $message : '');
    }

    private function isS1Promotion(TrainingTicket $ticket): bool {
        return $ticket->cert
            && User::find($ticket->controller_id)?->rating_id == 1
            && User::find($ticket->trainer_id)?->rating_id >= 4;
    }

    // Position type must match regex /^([A-Z]{2,3})(_([A-Z]{1,3}))?_(DEL|GND|TWR|APP|DEP|CTR)$/ to be accepted by VATUSA
    private function vatusaizePosition($ticket) {
        switch ($ticket->position) {
            case 100:
            case 101: return 'ZTL_DEL';
            case 105: return 'ZTL_GND';
            case 109: return 'ZTL_TWR';
            case 115: return 'ZTL_APP';
            case 102: return 'CLT_DEL';
            case 106: return 'CLT_GND';
            case 111: return 'CLT_TWR';
            case 116: return 'CLT_APP';
            case 104: return 'ATL_DEL';
            case 108: return 'ATL_GND';
            case 113: return 'ATL_TWR';
            case 117:
            case 118:
            case 119: return 'ATL_APP';
            case 121: return 'ZTL_CTR';
            default: return null;
        }
    }
}
