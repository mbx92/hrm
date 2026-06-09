<?php

namespace Database\Factories;

use App\Models\ShiftAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShiftAssignment>
 */
class ShiftAssignmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'effective_start_date' => '2020-01-01',
            'is_primary' => true,
        ];
    }
}
