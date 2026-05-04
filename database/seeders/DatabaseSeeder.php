<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@brgyexpress.local'],
            [
                'name' => 'Barangay Admin',
                'password' => Hash::make('password'),
                'role' => 'official',
                'phone' => null,
                'address' => null,
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'resident@brgyexpress.local'],
            [
                'name' => 'Juan Dela Cruz',
                'password' => Hash::make('password'),
                'role' => 'resident',
                'phone' => '09171234567',
                'address' => 'Blk 1 Lot 2, Purok Maligaya, Barangay Demo',
                'is_active' => true,
            ]
        );
    }
}
