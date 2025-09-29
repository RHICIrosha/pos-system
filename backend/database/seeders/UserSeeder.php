<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Developer (Main Admin)
        User::create([
            'name' => 'Developer Admin',
            'email' => 'developer@chocolateshop.com',
            'password' => Hash::make('developer123'),
            'role' => 'developer',
            'is_active' => true,
        ]);

        // Create Manager
        User::create([
            'name' => 'Shop Manager',
            'email' => 'manager@chocolateshop.com',
            'password' => Hash::make('manager123'),
            'role' => 'manager',
            'is_active' => true,
        ]);

        // Create Cashier
        User::create([
            'name' => 'Cashier One',
            'email' => 'cashier1@chocolateshop.com',
            'password' => Hash::make('cashier123'),
            'role' => 'cashier',
            'is_active' => true,
        ]);

        // Create additional Cashier
        User::create([
            'name' => 'Cashier Two',
            'email' => 'cashier2@chocolateshop.com',
            'password' => Hash::make('cashier123'),
            'role' => 'cashier',
            'is_active' => true,
        ]);

        $this->command->info('Users seeded successfully!');
        $this->command->info('Developer: developer@chocolateshop.com / developer123');
        $this->command->info('Manager: manager@chocolateshop.com / manager123');
        $this->command->info('Cashier1: cashier1@chocolateshop.com / cashier123');
        $this->command->info('Cashier2: cashier2@chocolateshop.com / cashier123');
    }
}
