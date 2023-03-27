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
        Schema::create('student_exam_grades', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->integer('course_id')->unsigned();
            $table->integer('exam_id')->unsigned();
            $table->tinyInteger('grade_point')->default(0);
            $table->boolean('grade_type')->default(true); //true => normal, false => special
            $table->string('grade_letter', 4)->nullable(); 
            $table->boolean('student_attended')->default(true); //true => attended, false => not attended

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('SET NULL');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('SET NULL');
                $table->foreign('exam_id')->references('id')->on('course_exams')->onDelete('SET NULL');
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
        Schema::dropIfExists('student_exam_grades');
    }
};
