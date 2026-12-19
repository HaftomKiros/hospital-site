<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('icon')->default('🏥');
            $table->string('title');
            $table->string('title_am')->nullable();
            $table->string('title_ti')->nullable();
            $table->text('description');
            $table->text('description_am')->nullable();
            $table->text('description_ti')->nullable();
            $table->string('image')->nullable();
            $table->string('head_doctor')->nullable();      // department head name
            $table->string('services_offered')->nullable(); // comma-separated quick list
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
