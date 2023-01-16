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
        Schema::create('admission_previous_education', function (Blueprint $table) {
            $table->id();
            $table->integer('admission_id')->unsigned();
            $table->tinyInteger('education_type');
            $table->string('school_name', 100)->nullable();
            $table->string('school_type', 30)->nullable();
            $table->string('school_city', 100)->nullable();
            $table->integer('school_country_id')->unsigned();
            $table->date('graduation_date')->nullable();
            $table->float('average', 6, 2)->nullable();
            $table->float('average_vkm', 4, 2)->nullable();
            $table->integer('study_language_id')->unsigned()->nullable();
            $table->string('diploma_no', 100)->nullable();
            $table->string('faculty', 100)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('program', 100)->nullable();
            $table->string('matriculation_no', 20)->nullable();
            $table->timestamps();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('admission_id')->references('id')->on('admissions')->restrictOnDelete();
                $table->foreign('school_country_id')->references('id')->on('countries')->restrictOnDelete();
                $table->foreign('study_language_id')->references('id')->on('student_languages')->restrictOnDelete();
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
        Schema::dropIfExists('admission_previous_education');
    }
};
