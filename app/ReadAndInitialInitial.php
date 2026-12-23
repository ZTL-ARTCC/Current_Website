<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReadAndInitialInitial extends Model {
    protected $table = 'read_and_initial_initials';

    public function controller(): HasOne {
        return $this->hasOne(User::class, 'id', 'controller_id');
    }

    public function getFormattedInitialedDateAttribute() {
        return $this->created_at->format('F j, Y H:i:s') . 'Z';
    }
}
