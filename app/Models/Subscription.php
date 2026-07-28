<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'technician_id',
        'plan_type',
        'amount',
        'status',
        'payment_method',
        'transaction_id',
        'starts_at',
        'ends_at',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('ends_at', '>', now());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired')
            ->orWhere(function ($q) {
                $q->where('ends_at', '<=', now())->where('status', '!=', 'cancelled');
            });
    }

    // Helper methods
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->ends_at > now();
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired' || ($this->ends_at && $this->ends_at <= now());
    }

    public function daysRemaining(): ?int
    {
        if (!$this->ends_at) return null;
        return now()->diffInDays($this->ends_at, false);
    }

    public function getPlanDuration(): int
    {
        return $this->plan_type === 'yearly' ? 365 : 30;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'active' => 'success',
            'pending' => 'warning',
            'expired' => 'danger',
            'cancelled' => 'secondary',
            'failed' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'active' => 'Active',
            'pending' => 'Awaiting Payment',
            'expired' => 'Expired',
            'cancelled' => 'Cancelled',
            'failed' => 'Payment Failed',
            default => ucfirst($this->status),
        };
    }
}
