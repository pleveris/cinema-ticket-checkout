<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Hall;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hall>
 */
final class HallFactory extends Factory
{
    protected $model = Hall::class;

    public function definition(): array
    {
        /** @var string $name */
        $name = sprintf(
            'Hall %s',
            $this->faker->randomElement(['A', 'B', 'C']) // @phpstan-ignore-line
        );

        return [
            'name' => $name,
        ];
    }
}
