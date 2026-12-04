<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employee_non_attendance_submissions', function (Blueprint $table) {
            $table->dropForeign(['schedule_date_time_id']);

            $table->foreign('schedule_date_time_id')
                ->references('id')
                ->on('schedule_date_times')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_non_attendance_submissions', function (Blueprint $table) {
            $table->dropForeign(['schedule_date_time_id']);

            $table->foreign('schedule_date_time_id')
                ->references('id')
                ->on('schedule_date_times')
                ->noActionOnDelete();
        });
    }
};