<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchCenter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'short_name',
        'director',
        'faculty',
        'description',
        'focus_areas',
        'established_year',
        'website',
        'email',
        'phone',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}