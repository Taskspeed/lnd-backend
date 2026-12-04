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
        Schema::create('employee_non_attendance_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nominated_employee_id')
                ->nullable()
                ->constrained('nominated_employees')
                ->noActionOnDelete();

            $table->foreignId('schedule_date_time_id')
                ->nullable()
                ->constrained('schedule_date_times')
                ->noActionOnDelete();

            $table->text('image')->nullable();

            $table->boolean('is_submitted')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_non_attendance_submissions');
    }
};
