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
        Schema::create('survey_questions', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('semester_id');
            $table->tinyInteger('lang_id');
            $table->tinyInteger('order');
            $table->text('text');

            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('semester_id')->references('id')->on('semesters');
                $table->foreign('lang_id')->references('id')->on('languages');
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
        Schema::dropIfExists('survey_questions');
    }
};
