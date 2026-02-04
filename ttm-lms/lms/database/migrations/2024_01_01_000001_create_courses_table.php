<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
            $table->string('featured_image')->nullable();
            $table->string('video_preview')->nullable();
            
            // Course settings
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->enum('access', ['free', 'paid', 'subscription'])->default('free');
            $table->decimal('price', 10, 2)->nullable();
            $table->integer('duration')->nullable(); // in days
            $table->integer('max_students')->nullable();
            
            // Course content
            $table->text('curriculum')->nullable(); // JSON structure
            $table->text('prerequisites')->nullable(); // JSON array of course IDs
            
            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            
            // Statistics
            $table->integer('enrollment_count')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('rating_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
