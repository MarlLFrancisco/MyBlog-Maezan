<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{

    use SoftDeletes;
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

<<<<<<< Updated upstream
    // a user must have only 1 status
    public function status() {
        return $this->belongsTo(Status::class, 'status_id');
    }

    // a user can have many or no blogs
    public function blog() {
        return $this->hasMany(Blog::class, 'user_id');
    }

    // a user can have many or no comments
    public function comments() {
        return $this->hasMany(Comment::class, 'user_id');
    }


=======
    public function blog()
    {
        return $this->hasMany(Blog::class, 'user_id');
    }

    public function status()
    {
        return $this->belongsTo(status::class, 'status_id');
    }
>>>>>>> Stashed changes
}
