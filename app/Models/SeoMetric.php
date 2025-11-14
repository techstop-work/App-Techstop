<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMetric extends Model
{
    protected $fillable = [
        'page_url',
        'title_length',
        'meta_description_length',
        'h1_count',
        'internal_links',
        'external_links',
        'images_without_alt',
        'page_load_time',
        'mobile_friendly',
        'ssl_enabled',
        'score',
        'checked_at'
    ];

    protected $casts = [
        'checked_at' => 'datetime',
        'mobile_friendly' => 'boolean',
        'ssl_enabled' => 'boolean'
    ];
}