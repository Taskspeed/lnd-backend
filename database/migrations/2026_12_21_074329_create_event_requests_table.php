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
        Schema::create('event_requests', function (Blueprint $table) {
            $table->id();
            $table->string('office_name')->nullable();
            $table->string('training_source')->nullable();
            $table->text('title')->nullable();
            // $table->text('date')->nullable();
            $table->text('venue')->nullable();
            $table->string('fee')->nullable();
            $table->string('activity')->nullable();
            $table->string('mode')->nullable();
            $table->string('source')->nullable();
            $table->string('training_classification')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        Schema::create('event_request_internal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_request_id')
                ->constrained('event_requests')
                ->cascadeOnDelete();
            $table->string('activity_design')->nullable();
            $table->string('memo')->nullable();
            $table->string('program_copy')->nullable();
            $table->string('speaker_profile')->nullable();
            $table->string('presentation')->nullable();
            $table->string('pre_test_assessment')->nullable();
            $table->string('post_test_assessment')->nullable();
            $table->string('nominated_participants')->nullable();
            $table->string('actual_attendance')->nullable();
            $table->string('documentation')->nullable();
            $table->string('post_activity_report')->nullable();
            $table->timestamps();
        });

        Schema::create('event_request_external', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_request_id')
                ->constrained('event_requests')
                ->cascadeOnDelete();
            $table->string('invitation')->nullable();
            $table->string('program_copy')->nullable();
            $table->string('speaker_profile')->nullable();
            $table->string('nomination_form')->nullable();
            $table->string('acknowledgement_receipt')->nullable();
            $table->string('nomination_slip')->nullable();
            $table->string('travel_order')->nullable();
            $table->string('attendance')->nullable();
            $table->string('documentation')->nullable();
            $table->string('certificate_of_attendance')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_requests');
        Schema::dropIfExists('event_request_internal');
        Schema::dropIfExists('event_request_external');
    }
};
