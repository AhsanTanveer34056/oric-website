<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundingOpportunity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'organization',
        'type',
        'deadline',
        'deadline_date',
        'description',
        'application_link',
        'budget',
        'status',
    ];

    protected $casts = [
        'deadline'      => 'date',
        'deadline_date' => 'date',
        'budget'        => 'decimal:2',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('deadline', '>=', now())->whereIn('status', ['active', 'upcoming']);
    }
}
