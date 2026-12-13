<?php

namespace App\Models;

use App\Notifications\ActivateAccountNotification;
use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, MustVerifyEmailTrait, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'is_active' => 'boolean',
        ];
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function mobileAccessCodes(): HasMany
    {
        return $this->hasMany(MobileAccessCode::class);
    }

    public function mobileDeviceSessions(): HasMany
    {
        return $this->hasMany(MobileDeviceSession::class);
    }

    /**
     * Determine if the user has an admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Determine if the user account is active.
     */
    public function isActive(): bool
    {
        return (bool) ($this->is_active ?? true);
    }

    /**
     * Revoke all active web and mobile sessions for this user.
     */
    public function revokeAllSessions(): void
    {
        $this->forceFill([
            'remember_token' => Str::random(60),
        ])->saveQuietly();

        $sessionTable = (string) config('session.table', 'sessions');
        if ($sessionTable !== '' && Schema::hasTable($sessionTable)) {
            DB::table($sessionTable)
                ->where('user_id', $this->getKey())
                ->delete();
        }

        if (Schema::hasTable('mobile_device_sessions')) {
            $this->mobileDeviceSessions()
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);
        }

        if (Schema::hasTable('mobile_access_codes')) {
            $this->mobileAccessCodes()
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);
        }
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new ActivateAccountNotification);
    }
}
