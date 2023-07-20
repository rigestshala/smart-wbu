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
        Schema::create('student_survey_results', function (Blueprint $table) {
            $table->id();
            $table->integer('survey_id');
            $table->integer('student_id');
            $table->integer('course_id');
            $table->integer('question_id');
            $table->tinyInteger('answer'); // 1=>never agree 2=>not agree 3=>indecisive 4=>agree 5=>comp. agree 6=> not available

            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('survey_id')->references('id')->on('student_surveys');
                $table->foreign('student_id')->references('id')->on('students');
                $table->foreign('course_id')->references('id')->on('courses');
                $table->foreign('question_id')->references('id')->on('survey_questions');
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
        Schema::dropIfExists('student_survey_results');
    }
};
