<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            // Purposive-sampling criteria from the research proposal:
            // respondent has used/seen AR and is a furniture UMKM consumer.
            $table->string('screening_ar_experience')->nullable();
            $table->string('screening_furniture_consumer')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('survey_responses', function (Blueprint $table) {
            $table->dropColumn(['screening_ar_experience', 'screening_furniture_consumer']);
        });
    }
};
