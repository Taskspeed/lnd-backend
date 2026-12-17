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
        Schema::create('speaker_educations', function (Blueprint $table) {
            //
            $table->foreignId('speaker_id')
                ->unique()
                ->constrained('speakers')
                ->cascadeOnDelete();
            $table->string('primary')->nullable();
            $table->string('secondary')->nullable();
            $table->string('trade_course')->nullable();
            $table->string('college')->nullable();
            $table->string('graduate_studies')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('speaker_educations');
    }
};
