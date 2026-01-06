<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;

class Event extends Model
{
    protected $fillable = [
        'title',
        'date',
        'location',
        'description',
        'vip_capacity',
        'normal_capacity',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'event_id', 'id');
    }
}
