<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'authors',
        'abstract',
        'journal',
        'doi',
        'external_link',
        'year',
        'category',
        'file_path',
        'status',
        'citations',
    ];

    protected $casts = [
        'year' => 'integer',
        'citations' => 'integer',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }
}
