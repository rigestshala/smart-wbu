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
        Schema::create('course_exams', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->integer('course_id')->unsigned();
            $table->tinyInteger('semester_id')->unsigned();
            $table->tinyInteger('classroom_id')->unsigned()->nullable();
            $table->smallInteger('observer_id')->nullable();
            $table->enum('type', ['midterm', 'quiz', 'project', 'term_project', 'lab', 'final', 'attendance'])->default('final');
            $table->tinyInteger('order')->default(0);
            $table->date('date')->nullable();
            $table->tinyInteger('percent')->default(0);
            $table->boolean('eval_method')->default(true); //true => normal, false => bell curve
            $table->string('curve_params')->nullable();
            $table->smallInteger('over_point')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->time('time')->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
                $table->foreign('classroom_id')->references('id')->on('classrooms')->onDelete('set null');
                $table->foreign('observer_id')->references('id')->on('personnel')->onDelete('set null');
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
        Schema::dropIfExists('course_exams');
    }
};
