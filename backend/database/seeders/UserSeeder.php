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
        // Create users using factory
        $userCount = 5; // You can adjust this number
        
        $this->command->info("Creating {$userCount} users...");
        
        User::factory()
            ->count($userCount)
            ->create();

        $this->command->info("Successfully created {$userCount} users!");
    }
}
