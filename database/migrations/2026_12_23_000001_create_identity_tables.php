<?php

use Database\Support\Schema as Constraint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('username', 60)->unique()->after('name');
            $table->string('phone', 30)->nullable()->unique()->after('email');
            // Strings, not ENUM: MySQL compares ENUM foreign keys by ordinal, not by text.
            $table->string('account_type', 10)->after('phone');
            $table->enum('status', ['active', 'suspended', 'disabled'])->default('active')->after('account_type');
            $table->string('locale', 2)->default('ar')->after('status');
            $table->softDeletes();
            // Target of the composite foreign keys that keep profile types apart.
            $table->unique(['id', 'account_type']);
        });

        Constraint::check('users', 'users_account_type', "account_type IN ('staff','student','parent')");

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->timestamps();
        });
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->timestamps();
        });
        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->restrictOnDelete();
            $table->primary(['user_id', 'role_id']);
        });
        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->enum('stage', ['preparatory', 'secondary']);
            $table->unsignedTinyInteger('level')->unique();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique();
            $table->string('account_type', 10)->default('student');
            $table->string('student_code', 30)->unique();
            $table->foreignId('grade_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->foreign(['user_id', 'account_type'])->references(['id', 'account_type'])->on('users')->restrictOnDelete();
        });
        Constraint::check('student_profiles', 'student_profiles_type', "account_type = 'student'");
        Schema::create('parent_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique();
            $table->string('account_type', 10)->default('parent');
            $table->timestamps();
            $table->foreign(['user_id', 'account_type'])->references(['id', 'account_type'])->on('users')->restrictOnDelete();
        });
        Constraint::check('parent_profiles', 'parent_profiles_type', "account_type = 'parent'");
        Schema::create('parent_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_profile_id')->constrained()->restrictOnDelete();
            $table->enum('relationship_type', ['father', 'mother', 'guardian']);
            // A link grants nothing until it is explicitly activated.
            $table->enum('status', ['pending', 'active', 'revoked'])->default('pending');
            $table->foreignId('authorized_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('authorized_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->unique(['parent_profile_id', 'student_profile_id']);
            $table->index(['parent_profile_id', 'status']);
            $table->index(['student_profile_id', 'status']);
        });
        Constraint::check('parent_student', 'parent_student_active_authorized', "status <> 'active' OR authorized_at IS NOT NULL");
    }

    public function down(): void
    {
        foreach (['parent_student', 'parent_profiles', 'student_profiles', 'grades', 'permission_role', 'role_user', 'permissions', 'roles'] as $table) {
            Schema::dropIfExists($table);
        }
        DB::statement('ALTER TABLE `users` DROP CONSTRAINT `users_account_type`');
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['id', 'account_type']);
            $table->dropColumn(['username', 'phone', 'account_type', 'status', 'locale', 'deleted_at']);
        });
    }
};
