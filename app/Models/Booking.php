<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'client_id', 'technician_id', 'service_id', 'job_request_id',
        'service', 'scheduled_date', 'address', 'notes',
        'total_amount', 'status', 'rejection_reason',
    ];

    protected $casts = ['scheduled_date' => 'datetime'];

    const STATUSES = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function serviceModel()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function jobRequest()
    {
        return $this->belongsTo(JobRequest::class);
    }

    public function jobCompletion()
    {
        return $this->hasOne(JobCompletion::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public static function generateReference(): string
    {
        return 'TF-' . strtoupper(uniqid());
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'     => 'warning',
            'confirmed'   => 'info',
            'in_progress' => 'primary',
            'completed'   => 'success',
            'cancelled'   => 'secondary',
            'rejected'    => 'danger',
            default       => 'secondary',
        };
    }

    public function canBeReviewed(): bool
    {
        return $this->status === 'completed' && !$this->review;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
