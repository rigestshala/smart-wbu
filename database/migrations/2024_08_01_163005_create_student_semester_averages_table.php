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
        Schema::create('student_semester_averages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedSmallInteger('semester_id');
            $table->decimal('credit_attempted', 5, 2)->default(0);
            $table->decimal('credit_completed', 5, 2)->default(0);
            $table->decimal('ects_attempted', 5, 2)->default(0);
            $table->decimal('ects_completed', 5, 2)->default(0);
            $table->decimal('grade_points', 6, 2)->default(0);
            $table->decimal('gpa', 5, 2)->default(0);
            $table->decimal('total_credit_attempted', 5, 2)->default(0);
            $table->decimal('total_credit_completed', 5, 2)->default(0);
            $table->decimal('total_ects_attempted', 5, 2)->default(0);
            $table->decimal('total_ects_completed', 5, 2)->default(0);
            $table->decimal('total_grade_points', 6, 2)->default(0);
            $table->decimal('cgpa', 5, 2)->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('students')->restrictOnDelete();
            $table->foreign('semester_id')->references('id')->on('semesters')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_semester_averages');
    }
};
