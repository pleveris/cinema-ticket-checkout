<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Schedule>
 */
final class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        return [
            'movie_id' => Movie::factory(),
            'hall_id' => Hall::factory(),
            'starts_at' => Carbon::now()->addDays($this->faker->numberBetween(1, 7)),
            'base_price' => $this->faker->randomElement([7.50, 8.00, 9.50]),
        ];
    }
}
