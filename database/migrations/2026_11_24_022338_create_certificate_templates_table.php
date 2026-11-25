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
        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_name')->nullable();
            $table->text('description')->nullable();

            // Original na file (hindi ginagalaw)
            $table->string('file_path');
            $table->string('file_name');
            $table->string('background_type', 10);   // pdf | image
            $table->unsignedBigInteger('file_size')->nullable();

            // Detected page details
            $table->string('orientation', 10);       // landscape | portrait
            $table->string('page_size', 20);         // A4, Letter, Custom...
            $table->unsignedInteger('canvas_width')->nullable();
            $table->unsignedInteger('canvas_height')->nullable();

            // Design (elements array) - nvarchar(max) sa SQL Server
            $table->json('design_config')->nullable();

            // $table->string('created_by', 50)->nullable(); // controlNo
            // $table->string('updated_by', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificate_templates');
    }
};
