<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name', 'last_name', 'name', 'email', 'phone', 'password', 'role',
        'city', 'bio', 'avatar', 'skills', 'experience',
        'is_verified', 'is_suspended', 'is_blocked',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_verified'       => 'boolean',
        'is_suspended'      => 'boolean',
        'is_blocked'        => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTechnician(): bool
    {
        return $this->role === 'technician';
    }

    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    public static function adminExists(): bool
    {
        return self::where('role', 'admin')->exists();
    }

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

    public function bookings()
    {
        return $this->bookingsAsTechnician();
    }

    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'client_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'technician_id');
    }

    public function approvedReviewsReceived()
    {
        return $this->hasMany(Review::class, 'technician_id')
            ->where('is_approved', true);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'client_id');
    }

    public function jobRequests()
    {
        return $this->hasMany(JobRequest::class, 'client_id');
    }

    public function portfolios()
    {
        return $this->hasMany(\App\Models\TechnicianPortfolio::class, 'technician_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function devisAsClient()
    {
        return $this->hasMany(Devis::class, 'client_id');
    }

    public function devisAsTechnician()
    {
        return $this->hasMany(Devis::class, 'technician_id');
    }

    public function jobCompletionsAsTechnician()
    {
        return $this->hasMany(JobCompletion::class, 'technician_id');
    }

    public function jobCompletionsAsClient()
    {
        return $this->hasMany(JobCompletion::class, 'client_id');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}") ?: $this->name;
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!$this->avatar) {
            return '';
        }

        return Storage::disk('public')->exists($this->avatar)
            ? Storage::url($this->avatar)
            : asset('storage/' . ltrim($this->avatar, '/'));
    }

    public function getAverageRatingAttribute(): float
    {
        return round($this->approvedReviewsReceived()->avg('rating') ?? 0, 1);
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
