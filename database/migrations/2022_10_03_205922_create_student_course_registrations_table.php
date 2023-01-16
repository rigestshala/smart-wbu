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
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->integer('semester_id')->unsigned();
            $table->integer('study_program_id')->unsigned();
            $table->string('approval_status')->default('waiting');
            $table->string('updated_by')->default('student');
            $table->string('course_list_status')->default('inactive');
            $table->string('add_drop')->default(0);
            $table->string('add_drop_status')->default(0);
            $table->date('add_drop_update_date')->nullable()->default(null);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
                $table->foreign('study_program_id')->references('id')->on('study_programs')->onDelete('set null');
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
