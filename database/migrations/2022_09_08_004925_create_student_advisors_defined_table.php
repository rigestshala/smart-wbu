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
        Schema::create('student_advisors_defined', function (Blueprint $table) {
            $table->id();
            $table->integer('semester_id')->unsigned();
            $table->integer('personnel_id')->unsigned();
            $table->integer('study_program_id')->unsigned();
            $table->integer('student_year')->unsigned()->default(1);

            $table->timestamps();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
                $table->foreign('personnel_id')->references('id')->on('personnel')->onDelete('set null');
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
        Schema::dropIfExists('student_advisors_defined');
    }
};
