<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'hours',
        'skate_id',
        'total_price',
        'status',
        'ticket_code',
    ];

    public function skate()
    {
        return $this->belongsTo(Skate::class);
    }
}
