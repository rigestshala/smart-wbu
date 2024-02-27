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
        Schema::create('diploma_supplement_data', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->unsignedTinyInteger('study_program_id');
            $table->string('main_qualification_areas', 50);
            $table->string('study_program_language', 20);
            $table->string('qualification_level', 30);
            $table->string('official_study_timespan', 100);
            $table->text('enrollment_conditions');
            $table->string('study_type', 50);
            $table->text('outcomes');
            $table->text('further_study_opportunity');
            $table->text('ability_to_work');
            $table->string('language', 2);

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('study_program_id')->references('id')->on('study_programs');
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
        Schema::dropIfExists('diploma_supplement_data');
    }
};
