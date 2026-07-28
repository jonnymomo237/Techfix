<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TechnicianPortfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'technician_id',
        'title',
        'description',
        'media_path',
        'media_type',
        'completion_date',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'completion_date' => 'date',
    ];

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function getUrlAttribute()
    {
        return $this->media_path ? asset('storage/' . $this->media_path) : null;
    }
}
