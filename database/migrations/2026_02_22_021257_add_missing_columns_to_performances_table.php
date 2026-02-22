<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performances', function (Blueprint $table) {
            // Only add columns that are missing
            if (!Schema::hasColumn('performances', 'employee_id')) {
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete()->after('id');
            }

            if (!Schema::hasColumn('performances', 'review_start')) {
                $table->date('review_start')->nullable()->after('employee_id');
            }

            if (!Schema::hasColumn('performances', 'review_end')) {
                $table->date('review_end')->nullable()->after('review_start');
            }

            if (!Schema::hasColumn('performances', 'rating')) {
                $table->decimal('rating', 3, 2)->nullable()->after('review_end'); // e.g., 4.5
            }

            if (!Schema::hasColumn('performances', 'status')) {
                $table->string('status')->default('pending')->after('rating');
            }

            if (!Schema::hasColumn('performances', 'comments')) {
                $table->text('comments')->nullable()->after('status');
            }

            // Do NOT add created_at/updated_at because they probably exist
        });
    }

    public function down(): void
    {
        Schema::table('performances', function (Blueprint $table) {
            if (Schema::hasColumn('performances', 'employee_id')) {
                $table->dropForeign(['employee_id']);
                $table->dropColumn('employee_id');
            }

            if (Schema::hasColumn('performances', 'review_start')) {
                $table->dropColumn('review_start');
            }

            if (Schema::hasColumn('performances', 'review_end')) {
                $table->dropColumn('review_end');
            }

            if (Schema::hasColumn('performances', 'rating')) {
                $table->dropColumn('rating');
            }

            if (Schema::hasColumn('performances', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('performances', 'comments')) {
                $table->dropColumn('comments');
            }
        });
    }
};