<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunity_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('applicant_name', 120);
            $table->string('applicant_email', 190);
            $table->string('phone', 40);
            $table->text('cover_letter');
            $table->string('resume_url', 500)->nullable();
            $table->json('answers')->nullable();
            $table->string('status', 24)->default('submitted');
            $table->timestamps();
            $table->unique(['listing_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunity_applications');
    }
};
