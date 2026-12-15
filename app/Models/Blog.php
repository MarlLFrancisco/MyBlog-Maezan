<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'body',
    ];

    use SoftDeletes;

<<<<<<< Updated upstream
    // A blog has at most 1 category
    public function Category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // A blog can have 0 to many tags (Many-to-Many)
    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag', 'blog_id', 'tag_id');
    }

    public function User() {
        // 2nd arg is FK, 3rd arg is nusers PK
        return $this->belongsTo(User::class, 'user_id', 'id')->withTrashed();
    }

    public function Comment() {
        // a blog can have many or no comments
        return $this->hasMany(Comment::class, 'blog_id');
    }
=======
    public function User()
    {
        // 2nd arg is FK, 3 arg is nusers PK
        return $this->belongsTo(User::class, 'user_id', 'id')->withTrashed();
    }

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'body',
    ];
>>>>>>> Stashed changes
}
