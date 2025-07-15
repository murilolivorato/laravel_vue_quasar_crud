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
        $adminUser = User::where('email', 'admin@example.com')->first();
        $johnUser = User::where('email', 'john@example.com')->first();
        $janeUser = User::where('email', 'jane@example.com')->first();

        $categories = TicketCategory::all();

        $tickets = [
            [
                'title' => 'Login page not working',
                'description' => 'I cannot log in to my account. The page shows an error.',
                'status' => TicketStatus::OPEN->value,
                'category_id' => $categories->where('name', 'Technical Support')->first()->id,
                'created_by' => $johnUser->id,
            ],
            [
                'title' => 'Add dark mode feature',
                'description' => 'Please add a dark mode option to the application.',
                'status' => TicketStatus::IN_PROGRESS->value,
                'category_id' => $categories->where('name', 'Feature Request')->first()->id,
                'created_by' => $janeUser->id,
            ],
            [
                'title' => 'Payment processing error',
                'description' => 'Getting an error when trying to process payment.',
                'status' => TicketStatus::RESOLVED->value,
                'category_id' => $categories->where('name', 'Billing Questions')->first()->id,
                'created_by' => $adminUser->id,
            ],
        ];

        foreach ($tickets as $ticketData) {
            Ticket::create($ticketData);
        }
    }
}
