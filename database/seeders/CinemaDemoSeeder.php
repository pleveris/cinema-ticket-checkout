<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\Seat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

final class CinemaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $movie = Movie::create([
            'title' => 'Test Movie',
            'description' => 'A thrilling story about something very interesting!',
            'duration_minutes' => 120,
        ]);

        $hall = Hall::create([
            'name' => 'Main Hall',
        ]);

        $rows = range('A', 'F');
        $numbers = range(1, 10);

        foreach ($rows as $row) {
            foreach ($numbers as $number) {
                Seat::create([
                    'hall_id' => $hall->id,
                    'row' => $row,
                    'number' => $number,
                    'label' => $row.$number,
                ]);
            }
        }

        $baseDate = Carbon::now()->startOfDay()->addDay();

        Schedule::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'starts_at' => $baseDate->copy()->setTime(18, 0),
            'base_price' => 8.50,
        ]);

        Schedule::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'starts_at' => $baseDate->copy()->setTime(20, 30),
            'base_price' => 9.00,
        ]);

        Schedule::create([
            'movie_id' => $movie->id,
            'hall_id' => $hall->id,
            'starts_at' => $baseDate->copy()->addDay()->setTime(19, 0),
            'base_price' => 8.00,
        ]);
    }
}
