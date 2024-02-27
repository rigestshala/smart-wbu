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
        Schema::create('student_courses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->integer('student_id')->unsigned()->default(0);
            $table->integer('semester_id')->unsigned()->default(0);
            $table->integer('course_id')->unsigned()->default(0);
            $table->decimal('attendance_percent')->default(0.00);
            $table->boolean('is_editable')->default(false);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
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
        Schema::dropIfExists('student_courses');
    }
};
