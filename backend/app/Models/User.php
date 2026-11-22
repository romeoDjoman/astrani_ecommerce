<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\HasName;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'firstname', 'lastname', 'email', 'password', 'phone', 'address', 'city', 'country', 'postal_code', 'profile_picture', 'addresses', 'is_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements HasName, MustVerifyEmail, FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'firstname', 'lastname', 'email', 'password', 'phone', 
        'address', 'city', 'country', 'postal_code', 'profile_picture', 
        'addresses', 'is_admin'
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_admin;
    }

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
            'is_admin' => 'boolean',
        ];
    }

    public function getFilamentName(): string
    {
        return trim("{$this->firstname} {$this->lastname}") ?: $this->email;
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function orderReturns()
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function sendEmailVerificationNotification()
    {
        $verifyUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'verification.verify',
            \Carbon\Carbon::now()->addMinutes(\Illuminate\Support\Facades\Config::get('auth.verification.expire', 60)),
            [
                'id' => $this->getKey(),
                'hash' => sha1($this->getEmailForVerification()),
            ]
        );

        $frontendUrl = env('FRONTEND_URL', 'https://group-astrani.com') . '/verify-email?token=' . urlencode($verifyUrl);

        \Illuminate\Support\Facades\Mail::to($this)->send(new \App\Mail\VerifyEmailMail($this, $frontendUrl));
    }

    public function sendPasswordResetNotification($token)
    {
        $resetUrl = env('FRONTEND_URL', 'https://group-astrani.com') . '/reset-password?token=' . $token . '&email=' . urlencode($this->getEmailForPasswordReset());

        \Illuminate\Support\Facades\Mail::to($this)->send(new \App\Mail\ResetPasswordMail($this, $resetUrl));
    }
}
