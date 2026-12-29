<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'artist',
        'location',
        'latitude',
        'longitude',
        'date',
        'time',
        'category',
        'price',
        'section_seats',
        'poster',
        'image_path',
        'tag',
        'poster_text',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price'         => 'integer',
            'section_seats' => 'array',
            'is_active'     => 'boolean',
        ];
    }
}