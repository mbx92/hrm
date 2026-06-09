<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_code');
            $table->string('full_name');
            $table->string('employment_status')->default('active');
            $table->string('employment_type')->default('permanent');
            $table->foreignId('manager_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->date('join_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->string('job_title')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'employee_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
