<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->integer('department_id')->unsigned()->default(0);
            $table->integer('semester_id')->unsigned()->default(0);
            $table->string('code', 20)->nullable();
            $table->string('name', 200)->nullable();
            $table->char('type')->nullable();
            $table->integer('semester_order')->default(0);
            $table->integer('lecture_hour_per_week')->default(0);
            $table->integer('seminar_hour_per_week')->default(0);
            $table->integer('lab_hour_per_week')->default(0);
            $table->decimal('credit', 5, 2)->default(0);
            $table->integer('ects')->default(0); //TODO: make ects numeric(5,2)
            $table->integer('midterm_count')->default(0);
            $table->integer('midterm_percent')->default(0);
            $table->integer('quiz_count')->default(0);
            $table->integer('quiz_percent')->default(0);
            $table->integer('project_count')->default(0);
            $table->integer('project_percent')->default(0);
            $table->integer('term_project_count')->default(0);
            $table->integer('term_project_percent')->default(0);
            $table->integer('lab_count')->default(0);
            $table->integer('lab_percent')->default(0);
            $table->integer('attendance_count')->default(0);
            $table->integer('attendance_percent')->default(0);
            $table->integer('final_percent')->default(0);
            $table->integer('off_classrom_study_count')->default(0);
            $table->integer('off_classrom_study_hour')->default(0);
            $table->integer('assignment_count')->default(0);
            $table->integer('assignment_hour')->default(0);
            $table->integer('midterm_hour')->default(0);
            $table->integer('final_hour')->default(0);
            $table->integer('other_count')->default(0);
            $table->integer('other_hour')->default(0);
            $table->text('classroom_hours')->nullable();
            $table->integer('section_order')->default(1);
            $table->string('name_en', 200)->nullable();
            $table->integer('old_id')->default(0);
            $table->integer('grades_finalized')->default(0);
            $table->integer('ref_id')->nullable();
            $table->integer('version_id')->nullable();
            $table->boolean('is_locked')->nullable()->default(false);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('courses');
    }
};
