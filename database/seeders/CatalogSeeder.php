<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Service;
use App\Models\Tour;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $airlines = [
            ['name' => 'هواپیمایی ماهان', 'code' => 'W5'],
            ['name' => 'هواپیمایی ایران‌ایر', 'code' => 'IR'],
            ['name' => 'هواپیمایی آسمان', 'code' => 'EP'],
        ];

        foreach ($airlines as $data) {
            Airline::updateOrCreate(['code' => $data['code']], $data);
        }

        $airports = [
            ['name' => 'فرودگاه بین‌المللی مهرآباد', 'code' => 'THR', 'city' => 'تهران', 'country' => 'ایران'],
            ['name' => 'فرودگاه بین‌المللی شهید دستغیب', 'code' => 'SYZ', 'city' => 'شیراز', 'country' => 'ایران'],
            ['name' => 'فرودگاه بین‌المللی شهید هاشمی‌نژاد', 'code' => 'MHD', 'city' => 'مشهد', 'country' => 'ایران'],
            ['name' => 'فرودگاه بین‌المللی امام خمینی', 'code' => 'IKA', 'city' => 'تهران', 'country' => 'ایران'],
        ];

        foreach ($airports as $data) {
            Airport::updateOrCreate(['code' => $data['code']], $data);
        }

        $services = [
            ['title' => 'رزرو بلیت هواپیما', 'description' => 'جستجو و رزرو پروازهای داخلی و خارجی', 'status' => 1, 'icon' => 'plane'],
            ['title' => 'رزرو تور مسافرتی', 'description' => 'انتخاب و رزرو تورهای گردشگری', 'status' => 1, 'icon' => 'map'],
            ['title' => 'پشتیبانی سفر', 'description' => 'پاسخ‌گویی به درخواست‌ها و پرسش‌های مسافران', 'status' => 1, 'icon' => 'headset'],
        ];

        foreach ($services as $data) {
            Service::updateOrCreate(['title' => $data['title']], $data);
        }

        $tehran = Airport::where('code', 'THR')->firstOrFail();
        $shiraz = Airport::where('code', 'SYZ')->firstOrFail();
        $mashhad = Airport::where('code', 'MHD')->firstOrFail();
        $mahan = Airline::where('code', 'W5')->firstOrFail();

        Flight::updateOrCreate(
            ['flight_number' => 'W5-1001'],
            [
                'airline_id' => $mahan->id,
                'departure_id' => $tehran->id,
                'arrival_airport_id' => $shiraz->id,
                'departure_datetime' => now()->addDays(10)->setTime(9, 30),
                'arrival_datetime' => now()->addDays(10)->setTime(11, 0),
                'price' => 2850000,
                'capacity' => 150,
                'status' => 0,
            ]
        );

        Flight::updateOrCreate(
            ['flight_number' => 'W5-1002'],
            [
                'airline_id' => $mahan->id,
                'departure_id' => $tehran->id,
                'arrival_airport_id' => $mashhad->id,
                'departure_datetime' => now()->addDays(14)->setTime(14, 0),
                'arrival_datetime' => now()->addDays(14)->setTime(15, 30),
                'price' => 3200000,
                'capacity' => 180,
                'status' => 0,
            ]
        );

        Tour::updateOrCreate(
            ['title' => 'تور فرهنگی شیراز'],
            [
                'departure' => 'تهران',
                'destination' => 'شیراز',
                'status' => 1,
                'description' => 'نمونه‌ای برای نمایش فرایند معرفی و رزرو تور.',
                'price' => 12500000,
                'capacity' => 20,
                'start_date' => now()->addDays(20)->startOfDay(),
                'end_date' => now()->addDays(23)->endOfDay(),
            ]
        );

        Tour::updateOrCreate(
            ['title' => 'تور زیارتی مشهد'],
            [
                'departure' => 'تهران',
                'destination' => 'مشهد',
                'status' => 1,
                'description' => 'داده نمونه جهت تست پنل مدیریت تورها.',
                'price' => 8900000,
                'capacity' => 30,
                'start_date' => now()->addDays(30)->startOfDay(),
                'end_date' => now()->addDays(33)->endOfDay(),
            ]
        );
    }
}
