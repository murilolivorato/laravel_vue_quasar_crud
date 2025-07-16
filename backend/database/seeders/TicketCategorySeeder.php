<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TicketCategory;
use App\Models\User;

class TicketCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users or create some if none exist
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->warn('No users found. Creating some users first...');
            $users = User::factory()->count(3)->create();
        }

        // Create categories using factory
        $categoryCount = 6; // You can adjust this number
        
        $this->command->info("Creating {$categoryCount} ticket categories...");
        
        TicketCategory::factory()
            ->count($categoryCount)
            ->create([
                'created_by' => $users->random()->id,
            ]);

        $this->command->info("Successfully created {$categoryCount} ticket categories!");
    }
}
