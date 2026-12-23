<?php

namespace App;

use App\Mail\ReadAndInitial;
use Auth;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\JoinClause;
use Mail;

class ReadAndInitialDoc extends Model {
    protected $table = 'read_and_initial_docs';

    public static $Group = [
        'ALL_USERS' => 'all_users',
        'TRAINING_STAFF' => 'training_staff',
        'INSTRUCTORS_ONLY' => 'instructors'
    ];

    public static $FormGroup = [
        'all_users' => 'All Users',
        'training_staff' => 'Training Staff',
        'instructors' => 'Instructors'
    ];

    public static function getControllerGroups(User $controller): array {
        $groups = [ReadAndInitialDoc::$Group['ALL_USERS']];

        if ($controller->hasRole('ins')) {
            array_push($groups, ReadAndInitialDoc::$Group['INSTRUCTORS_ONLY']);
            array_push($groups, ReadAndInitialDoc::$Group['TRAINING_STAFF']);
        }

        if ($controller->hasRole('mtr')) {
            array_push($groups, ReadAndInitialDoc::$Group['TRAINING_STAFF']);
        }

        return $groups;
    }

    public static function getControllerActionNeededCount(?User $controller = null): int {
        if (is_null($controller)) {
            $controller = Auth::user();
        }

        $user_groups = ReadAndInitialDoc::getControllerGroups($controller);

        return DB::table('read_and_initial_docs')
            ->leftJoin('read_and_initial_initials', function (JoinClause $join) use ($controller) {
                $join->on('read_and_initial_docs.id', '=', 'read_and_initial_initials.read_and_initial_doc_id')
                    ->where('read_and_initial_initials.controller_id', '=', $controller->id);
            })->whereIn('group', $user_groups)->where('is_active', true)->where('controller_id', null)->count();
    }

    public function publisher(): HasOne {
        return $this->hasOne(User::class, 'id', 'staff_id');
    }

    public function associatedFile(): HasOne {
        return $this->hasOne(File::class, 'id', 'file_id');
    }

    public function initials(): HasMany {
        return $this->hasMany(ReadAndInitialInitial::class, 'read_and_initial_doc_id');
    }

    public function getIsInitialedAttribute() {
        return ReadAndInitialInitial::where([
            'read_and_initial_doc_id' => $this->id,
            'controller_id' => Auth::id()
        ])->exists();
    }

    public function getFormattedDateAttribute() {
        return $this->created_at->format('F j, Y');
    }

    public function getPublishedByNameAttribute() {
        return $this->publisher->full_name;
    }

    public function getGroupNameAttribute() {
        if ($this->group == $this::$Group['ALL_USERS']) {
            return 'All Users';
        }

        if ($this->group == $this::$Group['TRAINING_STAFF']) {
            return 'Training Staff';
        }

        if ($this->group == $this::$Group['INSTRUCTORS_ONLY']) {
            return 'Instructors';
        }
    }

    public function getAffectedUsersAttribute() {
        $all_users = User::where('status', 1)->where('opt', 1)->get();

        if ($this->group == $this::$Group['TRAINING_STAFF']) {
            return $all_users->filter(function ($controller) {
                return $controller->hasRole('ins') || $controller->hasRole('mtr');
            });
        }

        if ($this->group == $this::$Group['INSTRUCTORS_ONLY']) {
            return $all_users->filter(function ($controller) {
                return $controller->hasRole('ins');
            });
        }

        return $all_users;
    }

    public function emailNotify() {
        if ($this->is_active) {
            $controllers_to_email = $this->affected_users;
            foreach ($controllers_to_email as $controller) {
                Mail::to($controller->email)->send(new ReadAndInitial($controller, $this));
            }
        }

    }

    public function show() {
        $this->is_shown = true;
        $this->save();
    }

    public function hide() {
        $this->is_active = false;
        $this->is_shown = false;
        $this->save();
    }

    public function activate() {
        if ($this->is_shown) {
            $this->is_active = true;
            $this->save();

            $this->emailNotify();
        }
    }

    public function deactivate() {
        $this->is_active = false;
        $this->save();
    }
}
