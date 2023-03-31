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
        Schema::create('student_final_grades', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->integer('course_id')->unsigned();
            $table->integer('exam_session_id')->unsigned();
            $table->enum('course_type', ['normal', 'deficiency', 'additional_exam']);
            $table->boolean('grade_type')->default(true); //true => normal, false => special
            $table->decimal('grade_point', 5, 2)->default(0);
            $table->string('grade_letter', 5)->nullable(); 
            $table->decimal('grade_over_four', 5, 2)->default(0);
            $table->decimal('grade_over_ten', 5, 2)->default(0);
            $table->boolean('is_na')->default(false); //true => not attended, false => attended

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('SET NULL');
                $table->foreign('exam_session_id')->references('id')->on('exam_sessions')->onDelete('SET NULL');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('SET NULL');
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
        Schema::dropIfExists('student_final_grades');
    }
};
