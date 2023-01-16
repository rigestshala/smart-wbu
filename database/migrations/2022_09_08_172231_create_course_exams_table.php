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
            $table->id();
            $table->integer('course_id')->unsigned();
            $table->integer('semester_id')->unsigned();
            $table->integer('type')->default(0);
            $table->integer('order')->default(0);
            $table->date('date')->nullable();
            $table->integer('percent')->default(0);
            $table->integer('over_point')->default(0);
            $table->boolean('is_locked')->default(0);
            $table->time('time')->nullable();
            $table->string('place')->nullable();
            $table->integer('observer')->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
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
        Schema::dropIfExists('course_exams');
    }
};
