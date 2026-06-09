<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'employee_id', 'leave_type_id', 'year', 'opening_balance', 'used_balance', 'adjustment', 'carried_forward', 'current_balance'])]
class LeaveBalance extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'opening_balance' => 'decimal:1',
            'used_balance' => 'decimal:1',
            'adjustment' => 'decimal:1',
            'carried_forward' => 'decimal:1',
            'current_balance' => 'decimal:1',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function ledgers(): HasMany
    {
        return $this->hasMany(LeaveBalanceLedger::class);
    }

    public function scopeForTenant(Builder $query, int $tenantId): Builder
    {
        return $query->where('tenant_id', $tenantId);
    }

    public function scopeForYear(Builder $query, int $year): Builder
    {
        return $query->where('year', $year);
    }

    public function recalculate(): void
    {
        $this->current_balance = $this->opening_balance
            + $this->adjustment
            + $this->carried_forward
            - $this->used_balance;
        $this->save();
    }
}
