<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visitor extends Model
{
    protected $table = 'visitors';

    protected $fillable = [
        'ip_address',
        'country',
        'country_code',
        'region',
        'city',
        'isp',
        'latitude',
        'longitude',
        'user_agent',
        'browser',
        'platform',
        'device',
        'referrer',
        'first_page',
        'last_page',
        'visits_count',
        'first_visited_at',
        'last_visited_at',
    ];

    protected $casts = [
        'first_visited_at' => 'datetime',
        'last_visited_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function pageVisits(): HasMany
    {
        return $this->hasMany(VisitorPageVisit::class, 'visitor_id')->orderByDesc('visited_at')->orderByDesc('id');
    }

    public function getLocationLabelAttribute(): string
    {
        $parts = array_filter([
            $this->city,
            $this->region,
            $this->country,
        ], fn ($v) => !empty($v));

        return !empty($parts) ? implode(', ', array_unique($parts)) : 'Unknown';
    }
}
