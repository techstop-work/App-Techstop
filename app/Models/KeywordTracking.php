<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeywordTracking extends Model
{
    protected $fillable = [
        'keyword',
        'page_url',
        'position',
        'search_volume',
        'difficulty',
        'tracked_at'
    ];

    protected $casts = [
        'tracked_at' => 'datetime'
    ];
}