<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\Flight;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Tour;
use App\Models\TourBooking;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer@asemangasht.test')->firstOrFail();
        $flight = Flight::where('flight_number', 'W5-1001')->firstOrFail();

        $booking = Booking::firstOrCreate(
            ['booking_code' => 'ASG-DEMO-0001'],
            [
                'user_id' => $customer->id,
                'flight_id' => $flight->id,
                'total_price' => $flight->price,
                'status' => 1,
            ]
        );

        if ($booking->bookingPassengers()->doesntExist()) {
            BookingPassenger::create([
                'booking_id' => $booking->id,
                'first_name' => 'آرمان',
                'last_name' => 'نمونه',
                'national_code' => null,
                'passport_number' => null,
                'birth_date' => '1995-05-15',
            ]);
        }

        Payment::firstOrCreate(
            ['transaction_code' => 'DEMO-TXN-0001'],
            [
                'booking_id' => $booking->id,
                'amount' => $booking->total_price,
                'payment_method' => 'demo',
                'status' => 1,
                'paid_at' => now(),
            ]
        );

        $tour = Tour::where('title', 'تور فرهنگی شیراز')->firstOrFail();

        TourBooking::firstOrCreate(
            ['user_id' => $customer->id, 'tour_id' => $tour->id],
            [
                'number_of_people' => 1,
                'total_price' => $tour->price,
                'status' => 1,
            ]
        );

        Message::firstOrCreate(
            [
                'user_id' => $customer->id,
                'description' => 'این یک پیام نمونه برای بررسی بخش پشتیبانی است.',
            ],
            ['status' => 0]
        );
    }
}
