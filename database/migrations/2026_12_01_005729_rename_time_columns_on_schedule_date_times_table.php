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
        Schema::table('schedule_date_times', function (Blueprint $table) {
            $table->renameColumn('morning_in', 'time_in_from');
            $table->renameColumn('morning_out', 'time_in_to');

            $table->renameColumn('afternoon_in', 'time_out_from');
            $table->renameColumn('afternoon_out', 'time_out_to');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedule_date_times', function (Blueprint $table) {
            $table->renameColumn('time_in_from', 'morning_in');
            $table->renameColumn('time_in_to', 'morning_out');

            $table->renameColumn('time_out_from', 'afternoon_in');
            $table->renameColumn('time_out_to', 'afternoon_out');
            //
        });
    }
};
