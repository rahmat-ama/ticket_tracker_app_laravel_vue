<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ticket::create([
            'user_id' => 1,
            'code' => 'TCKT-001',
            'title' => 'Sample Ticket Title',
            'description' => 'This is a sample description for the ticket.',
            'status' => 'open',
            'priority' => 'medium',
        ]);

        Ticket::create([
            'user_id' => 2,
            'code' => 'TCKT-002',
            'title' => 'Another Ticket Title',
            'description' => 'This is another sample description for the ticket.',
            'status' => 'onprogress',
            'priority' => 'high',
        ]);

        Ticket::create([
            'user_id' => 3,
            'code' => 'TCKT-003',
            'title' => 'Third Ticket Title',
            'description' => 'This is the third sample description for the ticket.',
            'status' => 'resolved',
            'priority' => 'low',
        ]);

        Ticket::create([
            'user_id' => 4,
            'code' => 'TCKT-004',
            'title' => 'Fourth Ticket Title',
            'description' => 'This is the fourth sample description for the ticket.',
            'status' => 'rejected',
            'priority' => 'medium',
        ]);

        Ticket::create([
            'user_id' => 5,
            'code' => 'TCKT-005',
            'title' => 'Fifth Ticket Title',
            'description' => 'This is the fifth sample description for the ticket.',
            'status' => 'open',
            'priority' => 'high',
        ]);
    }
}
