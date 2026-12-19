<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('position');           // position applying for
            $table->string('department')->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('cv_url')->nullable();  // link to CV (Google Drive / URL)
            $table->string('education');           // highest qualification
            $table->string('experience');          // years of experience
            $table->string('availability')->nullable(); // when can start
            $table->enum('status', ['new','reviewed','shortlisted','rejected','hired'])->default('new');
            $table->text('notes')->nullable();     // HR internal notes
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
