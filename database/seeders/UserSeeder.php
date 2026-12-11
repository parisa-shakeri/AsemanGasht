<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('is_admin', 1)->firstOrFail();
        $customerRole = Role::where('is_admin', 0)->firstOrFail();

        User::firstOrCreate(
            ['email' => 'admin@asemangasht.test'],
            [
                'first_name' => 'مدیر',
                'last_name' => 'آسمان گشت',
                'national_code' => null,
                'passport_number' => null,
                'phone' => null,
                'password' => Hash::make('ChangeMe123!'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@asemangasht.test'],
            [
                'first_name' => 'کاربر',
                'last_name' => 'آزمایشی',
                'national_code' => null,
                'passport_number' => null,
                'phone' => null,
                'password' => Hash::make('ChangeMe123!'),
                'role_id' => $customerRole->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
