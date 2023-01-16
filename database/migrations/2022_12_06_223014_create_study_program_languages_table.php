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
        Schema::create('study_program_languages', function (Blueprint $table) {
            $table->id();
            $table->integer('study_program_id')->unsigned();
            $table->integer('language_id')->unsigned();
            $table->year('start_year')->default(2011);

            $table->softDeletes();
            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('study_program_id')->references('id')->on('study_programs')->onDelete('set null');
                $table->foreign('language_id')->references('id')->on('languages')->onDelete('set null');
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
        Schema::dropIfExists('study_program_languages');
    }
};
