<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'slug',
        'image',
        'description',
        'is_active',
        'meta_title',
        'seo_keywords',
        'geo_region',
        'geo_place_name',
        'meta_description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '//'])) {
            return $this->image;
        }

        return asset($this->image);
    }

    public function getExcerptAttribute(): string
    {
        $plain = html_entity_decode(strip_tags($this->description ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/\s+/', ' ', trim($plain));

        return Str::limit($plain, 145);
    }

    public function getSafeHtmlAttribute(): string
    {
        $html = $this->description ?? '';

        return preg_replace('#<script\b[^>]*>(.*?)</script>#is', '', $html);
    }

    public function getSeoKeywordsListAttribute(): array
    {
        if (empty($this->seo_keywords)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->seo_keywords)), fn ($v) => $v !== ''));
    }
}
