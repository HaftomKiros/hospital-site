<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Services ──────────────────────────────────────────
        Schema::table('services', function (Blueprint $table) {
            $table->string('title_am')->nullable()->after('title');
            $table->string('title_ti')->nullable()->after('title_am');
            $table->text('description_am')->nullable()->after('description');
            $table->text('description_ti')->nullable()->after('description_am');
        });

        // ── Facilities / Departments ───────────────────────────
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('title_am')->nullable()->after('title');
            $table->string('title_ti')->nullable()->after('title_am');
            $table->text('description_am')->nullable()->after('description');
            $table->text('description_ti')->nullable()->after('description_am');
        });

        // ── Doctors ───────────────────────────────────────────
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('specialty_am')->nullable()->after('specialty');
            $table->string('specialty_ti')->nullable()->after('specialty_am');
            $table->text('bio_am')->nullable()->after('bio');
            $table->text('bio_ti')->nullable()->after('bio_am');
        });

        // ── Testimonials ──────────────────────────────────────
        Schema::table('testimonials', function (Blueprint $table) {
            $table->string('role_am')->nullable()->after('role');
            $table->string('role_ti')->nullable()->after('role_am');
            $table->text('content_am')->nullable()->after('content');
            $table->text('content_ti')->nullable()->after('content_am');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['title_am','title_ti','description_am','description_ti']);
        });
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn(['title_am','title_ti','description_am','description_ti']);
        });
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['specialty_am','specialty_ti','bio_am','bio_ti']);
        });
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropColumn(['role_am','role_ti','content_am','content_ti']);
        });
    }
};
