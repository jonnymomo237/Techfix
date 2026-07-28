<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devis extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'job_request_id',
        'technician_id',
        'client_id',
        'scope_of_work',
        'estimated_duration_hours',
        'cost_breakdown',
        'total_amount',
        'special_conditions',
        'notes',
        'status',
        'accepted_at',
        'rejected_at',
        'modification_count',
        'client_feedback',
    ];

    protected $casts = [
        'cost_breakdown' => 'array',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function jobRequest()
    {
        return $this->belongsTo(JobRequest::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    public function scopeAwaitingResponse($query)
    {
        return $query->whereIn('status', ['pending', 'modified']);
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isModified(): bool
    {
        return $this->status === 'modified';
    }

    public function canModify(): bool
    {
        return $this->status === 'pending' && $this->modification_count < 3;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'accepted' => 'success',
            'rejected' => 'danger',
            'modified' => 'info',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Awaiting Review',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
            'modified' => 'Modification Requested',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function getCostBreakdown(): array
    {
        return $this->cost_breakdown ?? [
            'labor' => 0,
            'materials' => 0,
            'transport' => 0,
            'other' => 0,
        ];
    }

    public function formatCostBreakdown(): array
    {
        $breakdown = $this->getCostBreakdown();
        return [
            'labor' => [
                'label' => 'Labor',
                'amount' => $breakdown['labor'] ?? 0,
            ],
            'materials' => [
                'label' => 'Materials',
                'amount' => $breakdown['materials'] ?? 0,
            ],
            'transport' => [
                'label' => 'Transport',
                'amount' => $breakdown['transport'] ?? 0,
            ],
            'other' => [
                'label' => 'Other',
                'amount' => $breakdown['other'] ?? 0,
            ],
        ];
    }
}
