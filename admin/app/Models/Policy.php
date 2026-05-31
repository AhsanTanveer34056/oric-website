<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'file_path',
        'external_link',
        'status',
        'effective_date',
        'sort_order',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];
}