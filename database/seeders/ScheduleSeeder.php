<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        Movie::where('status', 'now_playing')->each(function ($movie) {
            if ($movie->schedules()->count() === 0) {
                $movie->schedules()->createMany([
                    [
                        'studio_name' => 'Studio 1',
                        'show_date' => now()->toDateString(),
                        'show_time' => '13:00',
                        'price' => 35000,
                    ],
                    [
                        'studio_name' => 'Studio 1',
                        'show_date' => now()->toDateString(),
                        'show_time' => '16:30',
                        'price' => 35000,
                    ],
                    [
                        'studio_name' => 'Studio 2',
                        'show_date' => now()->toDateString(),
                        'show_time' => '19:30',
                        'price' => 45000,
                    ],
                ]);
            }
        });
    }
}