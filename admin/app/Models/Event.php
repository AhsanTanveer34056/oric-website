<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'event_date',
        'start_time',
        'end_time',
        'venue',
        'image',
        'registration_link',
        'seats',
        'registered',
        'status',
    ];

    protected $casts = [
        'event_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now())->whereIn('status', ['Upcoming', 'Open', 'Almost Full']);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}
