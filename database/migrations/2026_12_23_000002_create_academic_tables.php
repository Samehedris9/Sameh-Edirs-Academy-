<?php

use Database\Support\Schema as Constraint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30)->unique();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            // NULL unless active, so the unique index allows only one active year.
            $table->unsignedTinyInteger('active_key')->nullable()->virtualAs("if(status = 'active', 1, null)")->unique();
            $table->timestamps();
        });
        Constraint::check('academic_years', 'academic_years_dates', 'ends_on > starts_on');

        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->string('name_ar');
            $table->string('name_en');
            $table->unsignedTinyInteger('sequence');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamps();
            $table->unique(['academic_year_id', 'sequence']);
        });
        Constraint::check('terms', 'terms_dates', 'ends_on > starts_on');

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Enrichment programmes are deliberately separate from the official curriculum.
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('curriculum_sources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('publisher')->nullable();
            $table->string('edition', 50)->nullable();
            $table->unsignedSmallInteger('source_year')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('curriculum_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('grade_id')->constrained()->restrictOnDelete();
            $table->foreignId('curriculum_source_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('label', 60);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->foreignId('published_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['subject_id', 'grade_id', 'label']);
        });
        Constraint::check('curriculum_versions', 'curriculum_published_has_source', "status <> 'published' OR curriculum_source_id IS NOT NULL");

        Schema::create('curriculum_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_version_id')->constrained()->restrictOnDelete();
            $table->string('title_ar');
            $table->string('title_en')->nullable();
            $table->unsignedSmallInteger('position');
            $table->timestamps();
            $table->unique(['curriculum_version_id', 'position']);
        });
        Schema::create('curriculum_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_unit_id')->constrained()->restrictOnDelete();
            $table->string('title_ar');
            $table->string('title_en')->nullable();
            $table->unsignedSmallInteger('position');
            $table->string('source_pages', 40)->nullable();
            $table->timestamps();
            $table->unique(['curriculum_unit_id', 'position']);
        });
    }

    public function down(): void
    {
        foreach (['curriculum_lessons', 'curriculum_units', 'curriculum_versions', 'curriculum_sources', 'programs', 'subjects', 'terms', 'academic_years'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
