<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['display_name'];
    protected $table = 'categories';

    // A category may be used by many blogs
    public function Blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }
}
