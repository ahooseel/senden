<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@senden.id'],
            [
                'name' => 'Admin Senden',
                'password' => Hash::make('password123'),
            ]
        );

        $this->call([
            ShipmentSeeder::class,
        ]);
    }
}
