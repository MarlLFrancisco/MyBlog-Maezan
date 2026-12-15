<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    public function User() {
        // 2nd arg is FK, 3 arg is nusers PK
        return $this->belongsTo(User::class, 'user_id', 'id')->withTrashed();
    }
}
