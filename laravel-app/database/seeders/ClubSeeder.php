<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Club;
use Illuminate\Support\Str;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            [
                'name' => 'Taekwondo Club',
                'description' => 'A discipline of mind and body. Learn self-defence, improve fitness, and build character through the art of Taekwondo.',
                'teacher_in_charge' => 'Master K. Chen',
                'texture_theme' => 'red',
                'badge_icon' => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 2L3 7v9l9 5 9-5V7l-9-5zM12 4.1l7 3.9v7l-7 3.9-7-3.9v-7l7-3.9z"/></svg>',
                'status' => 'active',
            ],
            [
                'name' => 'Swimming Club',
                'description' => 'Dive into excellence. From beginners to competitive swimmers, our club fosters water safety and athletic performance.',
                'teacher_in_charge' => 'Mr. J. Waters',
                'texture_theme' => 'blue',
                'badge_icon' => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10c0-1.1.9-2 2-2h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6zM3 10l9-2 9 2"/></svg>',
                'status' => 'active',
            ],
            [
                'name' => 'Drama & Performing Arts',
                'description' => 'Unleash your creativity on stage. Express yourself through acting, set design, and theatrical production.',
                'teacher_in_charge' => 'Ms. D. Stage',
                'texture_theme' => 'gold',
                'badge_icon' => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>',
                'status' => 'active',
            ],
            [
                'name' => 'Debate & Public Speaking',
                'description' => 'Where voices become weapons of change. We cultivate critical thinkers who can articulate complex ideas with elegance and power.',
                'teacher_in_charge' => 'Ms. E. Moyo',
                'texture_theme' => 'gold',
                'badge_icon' => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
                'status' => 'active',
            ],
            [
                'name' => 'Robotics & Engineering',
                'description' => 'Build the future. From coding to hardware assembly, explore the world of robotics and innovative engineering solutions.',
                'teacher_in_charge' => 'Mr. R. Bot',
                'texture_theme' => 'blue',
                'badge_icon' => '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z"/></svg>',
                'status' => 'active',
            ],
        ];

        foreach ($clubs as $club) {
            Club::updateOrCreate(
                ['slug' => Str::slug($club['name'])],
                $club
            );
        }
    }
}
