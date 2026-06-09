<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('gender', 10)->nullable()->after('full_name');
        });

        Schema::table('leave_types', function (Blueprint $table) {
            $table->string('applicable_gender', 10)->default('all')->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('gender');
        });

        Schema::table('leave_types', function (Blueprint $table) {
            $table->dropColumn('applicable_gender');
        });
    }
};
