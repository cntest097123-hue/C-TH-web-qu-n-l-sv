<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 50)->nullable();
            $table->enum('role', ['admin', 'student'])->default('student');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        DB::table('users')
            ->whereNull('username')
            ->orderBy('id')
            ->chunkById(500, function ($users): void {
                foreach ($users as $user) {
                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['username' => 'legacy-'.$user->id]);
                }
            });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 50)->nullable(false)->change();
            $table->unique('username');
        });

        Schema::create('classes', function (Blueprint $table): void {
            $table->id();
            $table->string('class_code', 20)->unique();
            $table->string('class_name', 100);
            $table->string('cohort', 10)->nullable();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->foreignId('class_id')->constrained('classes')->restrictOnDelete();
            $table->string('student_code', 20)->unique();
            $table->string('full_name', 100);
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('email', 191)->nullable();
            $table->string('phone', 15)->nullable();
            $table->string('address', 255)->nullable();
            $table->enum('status', ['studying', 'on_leave', 'dropped', 'graduated'])->default('studying');
            $table->timestamps();
            $table->softDeletes();
            $table->index('class_id');
            $table->index('full_name');
        });

        Schema::create('subjects', function (Blueprint $table): void {
            $table->id();
            $table->string('subject_code', 20)->unique();
            $table->string('subject_name', 150);
            $table->unsignedTinyInteger('credits');
            $table->timestamps();
        });

        Schema::create('semesters', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 50);
            $table->string('academic_year', 9);
            $table->unsignedTinyInteger('term_no');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
            $table->unique(['academic_year', 'term_no']);
        });

        Schema::create('schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->string('teacher_name', 100)->nullable();
            $table->unsignedTinyInteger('day_of_week');
            $table->unsignedTinyInteger('start_period');
            $table->unsignedTinyInteger('end_period');
            $table->string('room', 20);
            $table->timestamps();
            $table->index(['class_id', 'semester_id']);
            $table->index(['semester_id', 'room', 'day_of_week']);
        });

        Schema::create('grades', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->decimal('process_score', 4, 2)->nullable();
            $table->decimal('final_score', 4, 2)->nullable();
            $table->decimal('total_score', 4, 2)->nullable();
            $table->string('letter_grade', 2)->nullable();
            $table->boolean('is_passed')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'subject_id', 'semester_id']);
            $table->index(['semester_id', 'subject_id']);
        });

        $this->addMySqlCheckConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('students');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('classes');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'role', 'is_active', 'deleted_at']);
        });
    }

    private function addMySqlCheckConstraints(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE subjects ADD CONSTRAINT chk_subjects_credits CHECK (credits BETWEEN 1 AND 10)');
        DB::statement('ALTER TABLE semesters ADD CONSTRAINT chk_semesters_dates CHECK (start_date IS NULL OR end_date IS NULL OR end_date >= start_date)');
        DB::statement('ALTER TABLE semesters ADD CONSTRAINT chk_semesters_term_no CHECK (term_no BETWEEN 1 AND 3)');
        DB::statement('ALTER TABLE schedules ADD CONSTRAINT chk_schedules_day CHECK (day_of_week BETWEEN 2 AND 8)');
        DB::statement('ALTER TABLE schedules ADD CONSTRAINT chk_schedules_periods CHECK (start_period BETWEEN 1 AND 12 AND end_period BETWEEN start_period AND 12)');
        DB::statement('ALTER TABLE schedules ADD CONSTRAINT chk_schedules_session CHECK ((start_period BETWEEN 1 AND 3 AND end_period BETWEEN 1 AND 3) OR (start_period BETWEEN 4 AND 6 AND end_period BETWEEN 4 AND 6) OR (start_period BETWEEN 7 AND 9 AND end_period BETWEEN 7 AND 9) OR (start_period BETWEEN 10 AND 12 AND end_period BETWEEN 10 AND 12))');
        DB::statement('ALTER TABLE grades ADD CONSTRAINT chk_grades_process_score CHECK (process_score IS NULL OR process_score BETWEEN 0 AND 10)');
        DB::statement('ALTER TABLE grades ADD CONSTRAINT chk_grades_final_score CHECK (final_score IS NULL OR final_score BETWEEN 0 AND 10)');
        DB::statement('ALTER TABLE grades ADD CONSTRAINT chk_grades_total_score CHECK (total_score IS NULL OR total_score BETWEEN 0 AND 10)');
    }
};
