<?php

namespace Database\Factories;

use App\Models\Holiday;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Holiday>
 */
class HolidayFactory extends Factory
{
    protected $model = Holiday::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->sentence(3),
            'holiday_date' => $this->faker->dateTimeBetween('2026-01-01', '2026-12-31')->format('Y-m-d'),
            'description' => $this->faker->optional()->sentence(),
            'is_recurring_yearly' => false,
            'is_active' => true,
        ];
    }
}
