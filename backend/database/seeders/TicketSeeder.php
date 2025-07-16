<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Enums\TicketStatus;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing users and categories
        $users = User::all();
        $categories = TicketCategory::all();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Creating some users first...');
            $users = User::factory()->count(3)->create();
        }

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Creating some categories first...');
            $categories = TicketCategory::factory()->count(3)->create();
        }

        // Create tickets using factory
        $ticketCount = 10; // You can adjust this number
        
        $this->command->info("Creating {$ticketCount} tickets...");
        
        Ticket::factory()
            ->count($ticketCount)
            ->create([
                'created_by' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

        $this->command->info("Successfully created {$ticketCount} tickets!");
    }
}
