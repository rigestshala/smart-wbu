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
        Schema::create('student_transfer_courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id')->nullable();
            $table->unsignedBigInteger('student_id')->default(0);
            $table->unsignedBigInteger('transfer_id')->default(0);
            $table->unsignedTinyInteger('grade_type')->default(1)->comment('1 => normal, 2 => special');
            $table->decimal('grade_point', 5, 2)->default(0);
            $table->string('grade_letter', 5)->nullable();
            $table->decimal('grade_over_four', 3, 2)->default(0);
            $table->decimal('grade_over_ten', 4, 2)->default(0);
          

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('transfer_id')->references('id')->on('student_transfers')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_transfer_courses');
    }
};
