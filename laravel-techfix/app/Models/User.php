<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'name', 'email', 'phone',
        'password', 'role', 'is_verified', 'is_suspended', 'is_blocked',
        'city', 'bio', 'avatar', 'skills', 'experience',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_verified'       => 'boolean',
        'is_suspended'      => 'boolean',
        'is_blocked'        => 'boolean',
    ];

    /* ─── Roles ─────────────────────────────────────────── */
    public function isAdmin():      bool { return $this->role === 'admin'; }
    public function isTechnician(): bool { return $this->role === 'technician'; }
    public function isClient():     bool { return $this->role === 'client'; }

    public static function adminExists(): bool
    {
        return self::where('role', 'admin')->exists();
    }

    /* ─── Relationships ──────────────────────────────────── */
    public function services()
    {
        return $this->hasMany(Service::class, 'technician_id');
    }

    public function bookingsAsClient()
    {
        return $this->hasMany(Booking::class, 'client_id');
    }

    public function bookingsAsTechnician()
    {
        return $this->hasMany(Booking::class, 'technician_id');
    }

    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'client_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'technician_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'client_id');
    }

    /* ─── Helpers ────────────────────────────────────────── */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}") ?: $this->name;
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->reviewsReceived()->avg('rating') ?? 0, 1);
    }

    public function getTotalJobsAttribute(): int
    {
        return $this->bookingsAsTechnician()->where('status', 'completed')->count();
    }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            'admin'      => route('admin.dashboard'),
            'technician' => route('technician.dashboard'),
            default      => route('client.dashboard'),
        };
    }
}
