<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'client_id', 'technician_id',
        'rating', 'comment', 'is_approved',
    ];

    protected $casts = ['is_approved' => 'boolean'];

    public function booking()   { return $this->belongsTo(Booking::class); }
    public function client()    { return $this->belongsTo(User::class, 'client_id'); }
    public function technician(){ return $this->belongsTo(User::class, 'technician_id'); }

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}
