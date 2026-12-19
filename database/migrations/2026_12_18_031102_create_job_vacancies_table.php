<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('department');
            $table->string('type')->default('Full-time');         // Full-time, Part-time, Contract
            $table->string('location')->nullable()->default('Semere Primary Hospital');
            $table->text('requirements');
            $table->text('responsibilities')->nullable();
            $table->text('qualifications')->nullable();
            $table->string('salary_range')->nullable();
            $table->date('deadline')->nullable();
            $table->integer('vacancies_count')->default(1);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
