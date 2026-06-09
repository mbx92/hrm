<?php

namespace Database\Factories;

use App\Models\WorkSchedule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkSchedule>
 */
class WorkScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Jam Kerja Reguler',
            'timezone' => 'Asia/Jakarta',
            'workdays' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
            'default_start_time' => '09:00',
            'default_end_time' => '17:00',
            'late_tolerance_minutes' => 15,
            'is_default' => false,
        ];
    }

    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => true,
        ]);
    }
}
