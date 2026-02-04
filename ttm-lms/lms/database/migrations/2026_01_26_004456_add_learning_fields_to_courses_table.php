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
        Schema::table('courses', function (Blueprint $table) {
            $table->text('instructions')->nullable()->after('description');
            $table->text('learning_guidelines')->nullable()->after('instructions');
            $table->text('assessment_guide')->nullable()->after('learning_guidelines');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['instructions', 'learning_guidelines', 'assessment_guide']);
        });
    }
};
