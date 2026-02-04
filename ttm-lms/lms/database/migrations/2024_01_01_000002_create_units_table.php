<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content')->nullable();
            $table->text('description')->nullable();
            
            // Unit settings
            $table->integer('order')->default(0);
            $table->enum('unit_type', ['text', 'video', 'audio', 'document', 'assignment', 'quiz'])->default('text');
            $table->string('video_url')->nullable();
            $table->string('audio_url')->nullable();
            $table->string('document_url')->nullable();
            $table->integer('duration')->nullable(); // in minutes
            
            // Access control
            $table->boolean('is_free')->default(false);
            $table->boolean('is_draft')->default(false);
            
            // Dependencies
            $table->foreignId('prerequisite_unit_id')->nullable()->constrained('units')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
