<?php

use Database\Support\Schema as Constraint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('curriculum_lesson_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('instructions');
            $table->decimal('max_marks', 6, 2);
            $table->dateTime('due_at')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['group_id', 'status']);
        });
        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->text('body')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('awarded_marks', 6, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();
            $table->unique(['assignment_id', 'student_profile_id'], 'submission_once');
        });

        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('grade_id')->constrained()->restrictOnDelete();
            $table->foreignId('curriculum_lesson_id')->nullable()->constrained()->restrictOnDelete();
            $table->enum('type', ['single_choice', 'multiple_choice', 'true_false', 'short_text', 'essay']);
            $table->text('body');
            $table->decimal('default_marks', 6, 2);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['subject_id', 'grade_id']);
        });
        Constraint::check('questions', 'questions_marks', 'default_marks > 0');
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_correct')->default(false);
            $table->unsignedTinyInteger('position');
            $table->timestamps();
            $table->unique(['question_id', 'position']);
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('instructions')->nullable();
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedTinyInteger('max_attempts')->default(1);
            $table->dateTime('opens_at');
            $table->dateTime('closes_at');
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->json('settings')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['group_id', 'status', 'opens_at', 'closes_at'], 'exams_availability');
        });
        Constraint::check('exams', 'exams_window', 'closes_at > opens_at AND duration_minutes > 0 AND max_attempts > 0');
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->restrictOnDelete();
            $table->foreignId('question_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->decimal('marks', 6, 2);
            $table->timestamps();
            $table->unique(['exam_id', 'question_id']);
            $table->unique(['exam_id', 'position']);
        });
        Constraint::check('exam_questions', 'exam_questions_marks', 'marks > 0');

        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('attempt_number');
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->dateTime('started_at');
            $table->dateTime('expires_at');
            $table->dateTime('submitted_at')->nullable();
            $table->json('exam_snapshot'); // title, timing, attempt limit, grading settings
            $table->decimal('total_marks', 7, 2);
            $table->timestamps();
            $table->unique(['exam_id', 'student_profile_id', 'attempt_number'], 'attempt_number_once');
            $table->index(['student_profile_id', 'status']);
        });
        Schema::create('exam_attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->constrained()->restrictOnDelete();
            $table->foreignId('source_question_id')->nullable()->constrained('questions')->restrictOnDelete();
            $table->string('type', 30);
            $table->text('body');
            $table->json('options_snapshot'); // includes the answer key: never send to students
            $table->decimal('marks', 6, 2);
            $table->unsignedSmallInteger('position');
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['exam_attempt_id', 'position']);
        });
        Schema::create('exam_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_question_id')->unique()->constrained()->restrictOnDelete();
            $table->json('answer')->nullable();
            $table->decimal('awarded_marks', 6, 2)->nullable();
            $table->boolean('is_auto_graded')->default(false);
            $table->foreignId('graded_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('graded_at')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();
        });

        // Assessment results are the only evidence of mastery the platform stores.
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_attempt_id')->unique()->constrained()->restrictOnDelete();
            $table->decimal('score', 7, 2);
            $table->decimal('max_score', 7, 2);
            $table->enum('status', ['draft', 'under_review', 'approved', 'published'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });
        Constraint::check('exam_results', 'results_score_range', 'score >= 0 AND score <= max_score');
        Constraint::check('exam_results', 'results_approval_recorded', "status NOT IN ('approved','published') OR approved_at IS NOT NULL");

        Schema::create('result_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_result_id')->constrained()->restrictOnDelete();
            $table->decimal('old_score', 7, 2);
            $table->decimal('new_score', 7, 2);
            $table->text('reason');
            $table->foreignId('corrected_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });
        Constraint::check('result_corrections', 'result_correction_reason', 'char_length(trim(reason)) > 0');
    }

    public function down(): void
    {
        foreach (['result_corrections', 'exam_results', 'exam_answers', 'exam_attempt_questions', 'exam_attempts', 'exam_questions', 'exams', 'question_options', 'questions', 'assignment_submissions', 'assignments'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
