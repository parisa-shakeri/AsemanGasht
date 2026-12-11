<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['is_admin' => 1, 'name' => 'مدیر سامانه'],
            ['is_admin' => 0, 'name' => 'مشتری'],
        ] as $attributes) {
            $role = Role::withTrashed()->firstOrNew(['is_admin' => $attributes['is_admin']]);
            $role->name = $attributes['name'];

            if ($role->trashed()) {
                $role->restore();
            }

            $role->save();
        }
    }
}
