<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (!User::where('username', 'admin')->exists()) {
            User::create([
                'full_name' => 'Administrator',
                'username' => 'admin',
                'password' => 'admin123',
                'role' => 'admin',
            ]);
        }

        foreach (['Oziq-ovqat', 'Ichimliklar', 'Maishiy buyumlar'] as $name) {
            DB::table('categories')->insertOrIgnore(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        foreach ([
            'shop_name' => 'SmartDo‘kon',
            'shop_address' => '',
            'shop_phone' => '',
            'currency' => 'so‘m',
        ] as $key => $value) {
            DB::table('settings')->insertOrIgnore(['setting_key' => $key, 'setting_value' => $value, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
