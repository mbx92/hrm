<?php

namespace Database\Factories;

use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    protected $model = LeaveType::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word() . ' Leave',
            'code' => strtoupper($this->faker->unique()->lexify('??')),
            'description' => $this->faker->sentence(),
            'default_quota' => 12,
            'is_paid' => true,
            'applicable_gender' => 'all',
            'is_active' => true,
        ];
    }
}
