<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'description', 'monthly_price', 'annual_price', 'employee_limit', 'feature_flags', 'is_active'])]
class Plan extends Model
{
    protected function casts(): array
    {
        return [
            'feature_flags' => 'array',
            'is_active' => 'boolean',
            'monthly_price' => 'decimal:2',
            'annual_price' => 'decimal:2',
        ];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
