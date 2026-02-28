<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone',
        'id_number', 'nationality', 'address', 'date_of_birth'
    ];

    protected $casts = [
    'date_of_birth' => 'date',
];

    // Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
