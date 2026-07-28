<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'client_id', 'amount', 'commission',
        'technician_payout', 'status', 'payment_method',
        'transaction_id', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    const COMMISSION_RATE = 0.10;

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public static function calculateCommission(float $amount): array
    {
        $commission = round($amount * self::COMMISSION_RATE, 2);

        return [
            'amount'            => $amount,
            'commission'        => $commission,
            'technician_payout' => $amount - $commission,
        ];
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'paid'     => 'success',
            'pending'  => 'warning',
            'failed'   => 'danger',
            'refunded' => 'info',
            default    => 'secondary',
        };
    }
}
