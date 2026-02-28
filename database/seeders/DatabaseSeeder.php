<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Rooms
        $rooms = [
            ['room_number'=>'101','floor'=>1,'type'=>'standard','capacity'=>2,'price_per_night'=>99.99, 'status'=>'available','amenities'=>'WiFi, AC, TV','description'=>'Comfortable standard room'],
            ['room_number'=>'102','floor'=>1,'type'=>'standard','capacity'=>2,'price_per_night'=>99.99, 'status'=>'occupied', 'amenities'=>'WiFi, AC, TV'],
            ['room_number'=>'201','floor'=>2,'type'=>'deluxe',  'capacity'=>3,'price_per_night'=>159.00,'status'=>'available','amenities'=>'WiFi, AC, TV, Mini Bar, Ocean View'],
            ['room_number'=>'202','floor'=>2,'type'=>'deluxe',  'capacity'=>2,'price_per_night'=>159.00,'status'=>'available','amenities'=>'WiFi, AC, TV, Mini Bar'],
            ['room_number'=>'301','floor'=>3,'type'=>'suite',   'capacity'=>4,'price_per_night'=>299.00,'status'=>'available','amenities'=>'WiFi, AC, Smart TV, Mini Bar, Jacuzzi, Living Room'],
            ['room_number'=>'302','floor'=>3,'type'=>'suite',   'capacity'=>4,'price_per_night'=>349.00,'status'=>'maintenance','amenities'=>'WiFi, AC, Smart TV, Kitchenette, Balcony'],
            ['room_number'=>'401','floor'=>4,'type'=>'penthouse','capacity'=>6,'price_per_night'=>799.00,'status'=>'available','amenities'=>'WiFi, AC, Home Theater, Full Kitchen, Private Pool, 360 View'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }

        // Seed Guests
        $guests = [
            ['first_name'=>'James', 'last_name'=>'Wilson', 'email'=>'james.wilson@email.com','phone'=>'+1-555-0101','nationality'=>'American','id_number'=>'US123456'],
            ['first_name'=>'Emma',  'last_name'=>'Johnson','email'=>'emma.j@email.com',      'phone'=>'+44-7700-900100','nationality'=>'British','id_number'=>'GB789012'],
            ['first_name'=>'Raj',   'last_name'=>'Patel',  'email'=>'raj.patel@email.com',   'phone'=>'+91-98765-43210','nationality'=>'Indian','id_number'=>'IN345678'],
            ['first_name'=>'Sofia', 'last_name'=>'Martinez','email'=>'sofia.m@email.com',    'phone'=>'+34-612-345-678','nationality'=>'Spanish','id_number'=>'ES901234'],
        ];

        $guestIds = [];
        foreach ($guests as $guest) {
            $guestIds[] = Guest::create($guest)->id;
        }

        // Seed Bookings
        Booking::create([
            'guest_id'=>$guestIds[0],'room_id'=>2,'check_in'=>now()->subDays(2),'check_out'=>now()->addDays(3),
            'total_amount'=>499.95,'status'=>'checked_in','adults'=>2,'payment_status'=>'paid',
        ]);
        Booking::create([
            'guest_id'=>$guestIds[1],'room_id'=>3,'check_in'=>now()->addDays(5),'check_out'=>now()->addDays(8),
            'total_amount'=>477.00,'status'=>'confirmed','adults'=>2,'payment_status'=>'pending',
        ]);
        Booking::create([
            'guest_id'=>$guestIds[2],'room_id'=>5,'check_in'=>now()->subDays(10),'check_out'=>now()->subDays(7),
            'total_amount'=>897.00,'status'=>'checked_out','adults'=>3,'payment_status'=>'paid',
        ]);

        $this->command->info('✅ Hotel database seeded successfully!');
    }
}
