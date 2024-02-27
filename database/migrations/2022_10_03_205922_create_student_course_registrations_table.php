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
        Schema::create('student_course_registrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->integer('student_id')->unsigned();
            $table->smallInteger('semester_id')->unsigned();
            $table->enum('course_reg_status', ['approved', 'waiting', 'rejected']);
            $table->enum('course_reg_updated_by', ['advisor', 'student']);
            $table->enum('add_drop_status', ['approved', 'waiting', 'rejected'])->nullable();
            $table->enum('add_drop_updated_by', ['advisor', 'student'])->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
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
        Schema::dropIfExists('student_course_registrations');
    }
};
