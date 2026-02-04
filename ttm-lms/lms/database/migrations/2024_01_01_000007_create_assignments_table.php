<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('instructions')->nullable();
            
            // Assignment settings
            $table->integer('duration')->nullable(); // in days
            $table->dateTime('due_date')->nullable();
            $table->integer('max_points')->default(100);
            $table->boolean('allow_file_upload')->default(true);
            $table->json('allowed_file_types')->nullable();
            $table->integer('max_file_size')->nullable(); // in MB
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
