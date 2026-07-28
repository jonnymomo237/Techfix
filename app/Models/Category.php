<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /** Home construction & related trades (shown on welcome page). */
    public const HOME_CONSTRUCTION_SLUGS = [
        'plumbing',
        'electrical',
        'air-conditioning',
        'carpentry',
        'painting',
        'masonry',
        'solar-energy',
        'security-systems',
    ];

    protected $fillable = ['name', 'slug', 'icon', 'description'];

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function scopeHomeConstruction($query)
    {
        return $query->whereIn('slug', self::HOME_CONSTRUCTION_SLUGS);
    }

    public function iconClass(): string
    {
        return match ($this->slug) {
            'plumbing'          => 'fas fa-wrench',
            'electrical'        => 'fas fa-bolt',
            'air-conditioning'  => 'fas fa-snowflake',
            'carpentry'         => 'fas fa-hammer',
            'painting'          => 'fas fa-paint-roller',
            'masonry'           => 'fas fa-hard-hat',
            'solar-energy'      => 'fas fa-sun',
            'security-systems'  => 'fas fa-shield-alt',
            default             => 'fas fa-tools',
        };
    }
}
