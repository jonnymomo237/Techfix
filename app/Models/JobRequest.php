<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'title',
        'description',
        'category_id',
        'service_type',
        'location',
        'city',
        'budget_min',
        'budget_max',
        'preferred_date',
        'urgency',
        'status',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
    ];

    const STATUSES = ['open', 'in_negotiation', 'accepted', 'cancelled'];
    const URGENCIES = ['low', 'normal', 'high'];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function devis()
    {
        return $this->hasMany(Devis::class);
    }

    public function acceptedDevis()
    {
        return $this->hasOne(Devis::class)->where('status', 'accepted');
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'job_request_id');
    }
}
