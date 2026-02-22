<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Only add columns that are missing
            if (!Schema::hasColumn('attendances', 'employee_id')) {
                $table->foreignId('employee_id')->after('id')->constrained('employees')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('attendances', 'date')) {
                $table->date('date')->after('employee_id');
            }
            if (!Schema::hasColumn('attendances', 'time_in')) {
                $table->time('time_in')->nullable()->after('date');
            }
            if (!Schema::hasColumn('attendances', 'time_out')) {
                $table->time('time_out')->nullable()->after('time_in');
            }
            if (!Schema::hasColumn('attendances', 'hours_worked')) {
                $table->decimal('hours_worked', 5, 2)->nullable()->after('time_out');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['employee_id', 'date', 'time_in', 'time_out', 'hours_worked']);
        });
    }
};