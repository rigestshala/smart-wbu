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
        Schema::create('course_attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->integer('student_id')->unsigned();
            $table->integer('course_id')->unsigned();
            $table->integer('week_id')->unsigned();
            $table->smallInteger('semester_id')->unsigned();
            $table->tinyInteger('lecture_hours')->nullable();
            $table->tinyInteger('seminar_hours')->nullable();
            $table->tinyInteger('lab_hours')->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('SET NULL');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('SET NULL');
                $table->foreign('week_id')->references('id')->on('semester_weeks')->onDelete('SET NULL');
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('SET NULL');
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
        Schema::dropIfExists('course_attendances');
    }
};
