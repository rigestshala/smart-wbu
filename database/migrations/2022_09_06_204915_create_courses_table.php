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
            $table->tinyInteger('department_id')->unsigned()->default(0);
            $table->smallInteger('semester_id')->unsigned()->default(0);
            $table->string('code', 20)->nullable();
            $table->string('name', 200)->nullable();
            $table->string('name_en', 200)->nullable();
            $table->char('type', 1)->nullable();
            $table->tinyInteger('semester_order')->default(0);
            $table->decimal('lecture_hour_per_week', 4, 2)->default(0);
            $table->decimal('seminar_hour_per_week', 4, 2)->default(0);
            $table->decimal('lab_hour_per_week', 4, 2)->default(0);
            $table->decimal('credit', 5, 2)->default(0);
            $table->decimal('ects', 5, 2)->default(0);
            $table->tinyInteger('midterm_count')->default(0);
            $table->tinyInteger('midterm_percent')->default(0);
            $table->tinyInteger('quiz_count')->default(0);
            $table->tinyInteger('quiz_percent')->default(0);
            $table->tinyInteger('project_count')->default(0);
            $table->tinyInteger('project_percent')->default(0);
            $table->tinyInteger('term_project_count')->default(0);
            $table->tinyInteger('term_project_percent')->default(0);
            $table->tinyInteger('lab_count')->default(0);
            $table->tinyInteger('lab_percent')->default(0);
            $table->tinyInteger('attendance_count')->default(0);
            $table->tinyInteger('attendance_percent')->default(0);
            $table->integer('final_percent')->default(0);
            $table->tinyInteger('off_classroom_study_count')->default(0);
            $table->tinyInteger('off_classroom_study_hour')->default(0);
            $table->tinyInteger('assignment_count')->default(0);
            $table->tinyInteger('assignment_hour')->default(0);
            $table->tinyInteger('midterm_hour')->default(0);
            $table->tinyInteger('final_hour')->default(0);
            $table->tinyInteger('other_count')->default(0);
            $table->tinyInteger('other_hour')->default(0);
            $table->text('classroom_hours')->nullable();
            $table->tinyInteger('section_order')->default(1);
            $table->smallInteger('old_id')->default(0);
            $table->boolean('is_locked')->nullable()->default(false); // course evaluation is finished or not.
            $table->boolean('grades_finalized')->default(false); // lecturer has finalized course semester grades or not.
            $table->boolean('is_sealed')->default(false); // registrar office has sealed course or not.
            $table->smallInteger('ref_id')->nullable();
            $table->smallInteger('version_id')->nullable();
            $table->string('comment', 40)->nullable();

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
