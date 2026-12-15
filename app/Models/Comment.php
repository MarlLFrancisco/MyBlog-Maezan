<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    const UPDATED_AT = null;
    
    protected $fillable = [
        'blog_id',
        'user_id',
        'text', 
    ];

    // a comment must belong to only 1 user
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // a comment must belong to only 1 blog
    public function blog() {
        return $this->belongsTo(Blog::class, 'blog_id');
    }
}