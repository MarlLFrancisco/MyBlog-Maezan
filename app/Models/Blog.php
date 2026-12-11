<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    public function User() {
        // 2nd arg is FK, 3 arg is nusers PK
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
