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
        Schema::table('quizzes', function (Blueprint $table) {
            $table->enum('assessment_type', ['formative', 'summative'])->default('formative')->after('grading_type');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->enum('assessment_type', ['formative', 'summative'])->default('formative')->after('max_file_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('assessment_type');
        });

        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn('assessment_type');
        });
    }
};
