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
        Schema::create('curricula_definition_versions', function (Blueprint $table) {
            $table->id();
            $table->integer('study_program_id')->unsigned()->nullable();
            $table->smallInteger('start_year');
            $table->smallInteger('semesters');

            $table->timestamps();
            $table->softDeletes();
            if(env('WITH_FOREIGN_KEYS')){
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
        Schema::dropIfExists('curricula_definition_versions');
    }
};
