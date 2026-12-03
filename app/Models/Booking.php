<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'room_id',
        'check_in',
        'check_out',
        'total_nights',
        'room_quantity',
        'total_price',
        'payment_method',
        'payment_deadline',
        'payment_proof',
        'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'payment_deadline' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}