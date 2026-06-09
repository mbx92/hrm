<?php

namespace Database\Factories;

use App\Models\LeaveBalance;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveBalance>
 */
class LeaveBalanceFactory extends Factory
{
    protected $model = LeaveBalance::class;

    public function definition(): array
    {
        $current = $this->faker->numberBetween(0, 12);

        return [
            'year' => (int) now()->year,
            'opening_balance' => 12,
            'used_balance' => 0,
            'adjustment' => 0,
            'carried_forward' => 0,
            'current_balance' => $current,
        ];
    }
}
