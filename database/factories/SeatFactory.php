<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Hall;
use App\Models\Seat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seat>
 */
final class SeatFactory extends Factory
{
    protected $model = Seat::class;

    public function definition(): array
    {
        /** @var string $row */
        $row = $this->faker->randomElement(range('A', 'J'));

        /** @var int $number */
        $number = $this->faker->numberBetween(1, 20);

        return [
            'hall_id' => Hall::factory(),
            'row' => $row,
            'number' => $number,
            'label' => $row.$number,
        ];
    }
}
