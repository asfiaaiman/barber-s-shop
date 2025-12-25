<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin user
        User::factory()->create([
            'name' => 'Admin User',
            'phone' => '0511111111',
            'email' => 'admin@barbershop.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Barber users
        User::factory()->create([
            'name' => 'John Barber',
            'phone' => '0522222222',
            'email' => 'john@barbershop.com',
            'password' => Hash::make('password'),
            'role' => 'barber',
        ]);

        User::factory()->create([
            'name' => 'Mike Barber',
            'phone' => '0533333333',
            'email' => 'mike@barbershop.com',
            'password' => Hash::make('password'),
            'role' => 'barber',
        ]);

        // Create Regular users
        User::factory()->create([
            'name' => 'Regular User',
            'phone' => '0544444444',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        User::factory()->create([
            'name' => 'Test Customer',
            'phone' => '0555555555',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create additional test users
        User::factory(3)->create([
            'role' => 'user',
        ]);
    }
}
