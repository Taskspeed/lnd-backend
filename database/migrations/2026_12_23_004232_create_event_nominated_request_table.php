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
        Schema::create('event_nominated_request', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_request_id')
                ->constrained('event_requests')
                ->cascadeOnDelete();
            $table->string('control_no');
            $table->string('office')->nullable();
            $table->string('full_name')->nullable();
            $table->string('designation')->nullable();
            $table->string('status')->nullable();
            $table->string('sg')->nullable();
            $table->string('level')->nullable();
            $table->string('nominate_status')->nullable();
            $table->text('nominate_reason')->nullable();
            $table->text('nomination_remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_nominated_request');
    }
};
