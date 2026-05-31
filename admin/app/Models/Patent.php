<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patent extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'inventors',
        'patent_no',
        'filing_date',
        'patent_status',
        'technology',
        'country',
    ];

    protected $casts = [
        'filing_date' => 'date',
    ];
}
