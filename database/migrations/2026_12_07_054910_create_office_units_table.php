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
        Schema::create('office_units', function (Blueprint $table) {
            $table->id();
            $table->string('office_name')->nullable();
            $table->string('main_office')->nullable();
            $table->string('division')->nullable();
            $table->string('sub_office')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_units');
    }
};
