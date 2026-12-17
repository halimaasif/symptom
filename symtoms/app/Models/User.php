<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail; // Yahan import theek kar diya hai
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// SUCCESS: 'role' field yahan add kar diya gaya hai
#[Fillable(['name', 'email', 'phone', 'password', 'role'])] 
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail // Yahan implements add kar diya hai
{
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

    /**
     * Get all diagnostic symptoms history for the user.
     */
    public function symptoms()
    {
        // Yeh batata hai ke ek user ke paas multiple symptom records ho sakte hain
        return $this->hasMany(Symptom::class, 'user_id'); 
    }
}