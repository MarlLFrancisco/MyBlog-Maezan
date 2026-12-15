<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // A category may be used by many blogs
    public function blogs()
    {
        return $this->hasMany(Blog::class, 'category_id');
    }
}
