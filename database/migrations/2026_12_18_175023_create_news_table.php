<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_am')->nullable();
            $table->string('title_ti')->nullable();
            $table->string('slug')->unique();
            $table->enum('category', ['news','event','announcement','health-tip','press'])->default('news');
            $table->text('excerpt')->nullable();
            $table->text('excerpt_am')->nullable();
            $table->text('excerpt_ti')->nullable();
            $table->longText('body')->nullable();
            $table->longText('body_am')->nullable();
            $table->longText('body_ti')->nullable();
            $table->string('image')->nullable();
            $table->string('author')->nullable()->default('Semere Primary Hospital');
            $table->date('event_date')->nullable();     // for events
            $table->string('event_location')->nullable();
            $table->enum('status', ['published','draft'])->default('published');
            $table->timestamp('published_at')->nullable();
            $table->integer('sort_order')->default(0);
            $table->integer('views')->default(0);
            $table->timestamps();

            $table->index(['status','published_at']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
