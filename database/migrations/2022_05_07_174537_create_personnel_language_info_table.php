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
        Schema::create('personnel_language_info', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
            $table->tinyInteger('language_id')->unsigned();
            $table->boolean('is_main')->default(false);
            $table->string('level', 50)->nullable();
            $table->string('exam_type', 100)->nullable();
            $table->string('score', 50)->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
                $table->foreign('language_id')->references('id')->on('personnel_languages')->restrictOnDelete();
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
        Schema::dropIfExists('personnel_language_info');
    }
};
