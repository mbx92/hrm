<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'timezone', 'workdays', 'default_start_time', 'default_end_time', 'late_tolerance_minutes', 'is_default'])]
class WorkSchedule extends Model
{
    use HasFactory;
    protected function casts(): array
    {
        return [
            'workdays' => 'array',
            'default_start_time' => 'string',
            'default_end_time' => 'string',
            'is_default' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class);
    }
}
