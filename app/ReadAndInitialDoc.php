<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReadAndInitialDoc extends Model {
    protected $table = 'read_and_initial_docs';

    public static $Group = [
        'ALL_USERS' => 'all_users',
        'TRAINING_STAFF' => 'training_staff',
        'INSTRUCTORS_ONLY' => 'instructors'
    ];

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
        }
    }

    public function deactivate() {
        $this->is_active = false;
        $this->save();
    }
}
