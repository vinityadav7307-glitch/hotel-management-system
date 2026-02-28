<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id', 'room_id', 'check_in', 'check_out',
        'total_amount', 'status', 'adults', 'children',
        'special_requests', 'payment_status'
    ];

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
    ];

    // Relationships
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Accessors
    public function getNightsAttribute()
    {
        return Carbon::parse($this->check_in)->diffInDays(Carbon::parse($this->check_out));
    }

    // Calculate total from room price x nights
    public function calculateTotal()
    {
        if ($this->room) {
            return $this->room->price_per_night * $this->nights;
        }
        return 0;
    }
}
