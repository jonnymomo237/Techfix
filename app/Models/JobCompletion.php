<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'technician_id',
        'client_id',
        'technician_notes',
        'client_notes',
        'technician_confirmed',
        'client_confirmed',
        'technician_confirmed_at',
        'client_confirmed_at',
        'completion_finalized_at',
    ];

    protected $casts = [
        'technician_confirmed' => 'boolean',
        'client_confirmed' => 'boolean',
        'technician_confirmed_at' => 'datetime',
        'client_confirmed_at' => 'datetime',
        'completion_finalized_at' => 'datetime',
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

    public function isFullyConfirmed(): bool
    {
        return $this->technician_confirmed && $this->client_confirmed;
    }
}
