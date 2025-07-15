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
        $adminUser = User::where('email', 'admin@example.com')->first();

        $categories = [
            'Technical Support',
            'Bug Report',
            'Feature Request',
            'General Inquiry',
            'Account Issues',
            'Billing Questions'
        ];

        foreach ($categories as $categoryName) {
            TicketCategory::create([
                'name' => $categoryName,
                'created_by' => $adminUser->id,
            ]);
        }
    }
}
