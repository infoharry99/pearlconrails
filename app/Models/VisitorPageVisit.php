<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorPageVisit extends Model
{
    protected $table = 'visitor_page_visits';

    protected $fillable = [
        'visitor_id',
        'ip_address',
        'page_url',
        'page_path',
        'page_title',
        'referrer',
        'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class, 'visitor_id');
    }
}
