<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    // a status may be inhibited by many users
    public function user() {
        return $this->hasMany(User::class);
    }
}
