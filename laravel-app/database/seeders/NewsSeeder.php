<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'Victory College Wins National Robotics Championship',
                'category' => 'Achievement',
                'content' => 'Our senior team secured first place with a groundbreaking wastewater filtration drone, beating 20 other institutions in the national finals.',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'New Character-Focused Curriculum Launch',
                'category' => 'Academics',
                'content' => 'Pioneering a leadership-first approach to traditional subjects starting next term. This new module emphasizes ethics and emotional intelligence.',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'State-of-the-Art Innovation Hub Nears Completion',
                'category' => 'Campus',
                'content' => 'Scheduled for a grand opening in July, featuring Zimbabwe\'s most advanced school lab with 3D printers and VR testing zones.',
                'published_at' => now()->subDays(10),
            ],
        ];

        foreach ($news as $item) {
            News::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                $item
            );
        }
    }
}
