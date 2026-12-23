<?php

use Database\Support\Schema as Constraint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('name', 80);
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->enum('status', ['planned', 'active', 'closed'])->default('planned');
            $table->timestamps();
            $table->unique(['academic_year_id', 'name']);
        });
        Constraint::check('groups', 'groups_grade_or_program', 'grade_id IS NOT NULL OR program_id IS NOT NULL');

        Schema::create('group_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('curriculum_version_id')->nullable()->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->unique(['group_id', 'subject_id']);
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['active', 'suspended', 'withdrawn', 'completed'])->default('active');
            $table->date('enrolled_on');
            $table->date('ended_on')->nullable();
            // One open enrolment per student and group; ended rows remain as history.
            $table->unsignedTinyInteger('open_key')->nullable()->virtualAs("if(status in ('active','suspended'), 1, null)");
            $table->timestamps();
            $table->unique(['student_profile_id', 'group_id', 'open_key'], 'enrollments_one_open');
            $table->index(['student_profile_id', 'status']);
            $table->index(['group_id', 'status']);
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 0 = Sunday
            $table->time('starts_at'); // academy local time
            $table->time('ends_at');
            $table->string('location')->nullable();
            $table->date('effective_from');
            $table->date('effective_until')->nullable();
            $table->timestamps();
            $table->index(['group_id', 'day_of_week']);
        });
        Constraint::check('schedules', 'schedules_times', 'ends_at > starts_at AND day_of_week <= 6');

        Schema::create('classroom_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title');
            $table->dateTime('starts_at'); // UTC
            $table->dateTime('ends_at');
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->enum('delivery_mode', ['in_person', 'online'])->default('in_person');
            $table->enum('meeting_provider', ['google_meet', 'ms_teams', 'zoom'])->nullable();
            $table->text('meeting_url')->nullable(); // encrypted by the model
            $table->text('recording_url')->nullable(); // encrypted by the model
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['group_id', 'starts_at', 'status']);
        });
        Constraint::check('classroom_sessions', 'sessions_times', 'ends_at > starts_at');

        Schema::create('learning_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_lesson_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('group_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title');
            $table->enum('type', ['file', 'video', 'link']);
            $table->text('external_url')->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('material_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_material_id')->constrained()->restrictOnDelete();
            $table->string('disk', 30)->default('local');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->char('checksum', 64)->nullable();
            $table->timestamps();
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['present', 'absent', 'late', 'excused']);
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['classroom_session_id', 'student_profile_id'], 'attendance_session_student');
            $table->index(['student_profile_id', 'status']);
        });
        Schema::create('attendance_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_record_id')->constrained()->restrictOnDelete();
            $table->enum('old_status', ['present', 'absent', 'late', 'excused']);
            $table->enum('new_status', ['present', 'absent', 'late', 'excused']);
            $table->text('reason');
            $table->foreignId('corrected_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
        Constraint::check('attendance_corrections', 'attendance_correction_reason', 'char_length(trim(reason)) > 0');

        // Progress records what was worked through. It is not attendance and not mastery.
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('curriculum_lesson_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['not_started', 'in_progress', 'completed'])->default('not_started');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['student_profile_id', 'curriculum_lesson_id', 'academic_year_id'], 'progress_student_lesson_year');
        });
    }

    public function down(): void
    {
        foreach (['lesson_progress', 'attendance_corrections', 'attendance_records', 'material_files', 'learning_materials', 'classroom_sessions', 'schedules', 'enrollments', 'group_subjects', 'groups'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
