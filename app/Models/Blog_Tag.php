<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog_Tag extends Model
{
    protected $fillable = [
        'blog_id',
        'tag_id',
    ];
}