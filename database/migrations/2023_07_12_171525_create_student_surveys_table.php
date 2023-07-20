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
        Schema::create('student_surveys', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id');
            $table->date('termination_date');
            $table->smallInteger('semester_id');
            $table->tinyInteger('status'); // 0=>not saved 1=>saved 2=>showed
            
            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students');
                $table->foreign('course_id')->references('id')->on('courses');
                $table->foreign('semester_id')->references('id')->on('semesters');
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
        Schema::dropIfExists('student_surveys');
    }
};
