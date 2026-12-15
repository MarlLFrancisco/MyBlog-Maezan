<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $table = 'statuses';

    protected $fillable = [
        'display_name',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'status_id');
    }
}
