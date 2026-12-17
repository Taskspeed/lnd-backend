
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. FEEDBACK FORMS
        |--------------------------------------------------------------------------
        | Main feedback form information.
        */

        Schema::create('feedback_forms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_schedule_id')
                ->constrained('event_schedules')
                ->cascadeOnDelete();

            $table->text('event_name')->nullable();
            $table->text('title')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 2. FEEDBACK SECTIONS
        |--------------------------------------------------------------------------
        | Each feedback form can have multiple sections.
        */

        Schema::create('feedback_sections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feedback_form_id')
                ->constrained('feedback_forms')
                ->cascadeOnDelete();

            $table->text('title')->nullable();
            $table->text('description')->nullable();

            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 3. FEEDBACK QUESTIONS
        |--------------------------------------------------------------------------
        | Questions belong to a feedback form.
        */

        Schema::create('feedback_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feedback_form_id')
                ->constrained('feedback_forms')
                ->cascadeOnDelete();

            $table->text('question')->nullable();

            // radio, checkbox, dropdown, text, textarea, rating
            $table->text('question_type')->nullable();

            $table->boolean('is_required')->default(false);

            $table->boolean('is_open')->default(false);

            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 4. FEEDBACK QUESTION OPTIONS
        |--------------------------------------------------------------------------
        | Choices for radio, checkbox, and dropdown questions.
        */

        Schema::create('feedback_question_options', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feedback_question_id')
                ->constrained('feedback_questions')
                ->cascadeOnDelete();

            $table->text('option_text');

            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });


        /*
        |--------------------------------------------------------------------------
        | 5. FEEDBACK SECTION ITEMS
        |--------------------------------------------------------------------------
        | Controls the order of title/description blocks
        | and questions inside each section.
        */

        Schema::create('feedback_section_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feedback_section_id')
                ->constrained('feedback_sections')
                ->cascadeOnDelete();

            // title_description or question
            // $table->text('item_type');

            // Used for title and description blocks
            $table->text('title')->nullable();
            $table->text('description')->nullable();

            // Used when item_type = question
            $table->foreignId('feedback_question_id')
                ->nullable()
                ->constrained('feedback_questions')
            ->noActionOnDelete();

            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->index([
                'feedback_section_id',
                'sort_order'
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | 6. FEEDBACK ANSWERS
        |--------------------------------------------------------------------------
        | Stores employee survey responses.
        */

        Schema::create('feedback_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('feedback_question_id')
                ->constrained('feedback_questions')
                ->cascadeOnDelete();

            $table->foreignId('nominated_employee_id')
                ->constrained('nominated_employees')
                ->noActionOnDelete();

            // For checkbox, JSON array can be stored here.
            $table->text('answer_text')->nullable();

            $table->timestamps();

            // One answer per employee per question.
            $table->unique([
                'feedback_question_id',
                'nominated_employee_id'
            ]);
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('feedback_answers');
        Schema::dropIfExists('feedback_section_items');
        Schema::dropIfExists('feedback_question_options');
        Schema::dropIfExists('feedback_questions');
        Schema::dropIfExists('feedback_sections');
        Schema::dropIfExists('feedback_forms');
    }
};
