<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\HasName;

use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'firstname', 'lastname', 'email', 'password', 'phone', 'address', 'city', 'country', 'postal_code', 'profile_picture', 'addresses'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements HasName, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    const UPDATED_AT = null;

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
            'addresses' => 'array',
        ];
    }

    public function getFilamentName(): string
    {
        return trim("{$this->firstname} {$this->lastname}") ?: $this->email;
    }
}
