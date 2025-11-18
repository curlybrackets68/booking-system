<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'booking_date',
        'booking_type',
        'booking_slot',
        'start_time',
        'end_time',
        'is_full_day',
        'is_first_half',
        'is_second_half',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'is_full_day' => 'boolean',
        'is_first_half' => 'boolean',
        'is_second_half' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
