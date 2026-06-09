<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'address', 'phone', 'email', 'website', 'logo_path', 'tax_id', 'industry', 'company_size'])]
class CompanyProfile extends Model
{
    protected $table = 'company_profiles';

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
