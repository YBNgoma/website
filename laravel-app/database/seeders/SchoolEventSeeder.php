<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolEvent;

class SchoolEventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Innovation Hub Grand Opening',
                'description' => 'Unveiling our new state-of-the-art lab and VR station.',
                'start_date' => now()->addDays(14)->setTime(9, 0),
                'type' => 'Academic',
            ],
            [
                'title' => 'Inter-High Athletics Finals',
                'description' => 'Cheer for Victory at the National Stadium.',
                'start_date' => now()->addDays(20)->setTime(8, 0),
                'type' => 'Sports',
            ],
            [
                'title' => 'Cultural Night 2024',
                'description' => 'Celebrating Zimbabwe\'s heritage through performance.',
                'start_date' => now()->addDays(30)->setTime(18, 0),
                'type' => 'Cultural',
            ],
        ];

        foreach ($events as $event) {
            SchoolEvent::create($event);
        }
    }
}
