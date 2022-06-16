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
            $table->integer('language_id')->unsigned();
            $table->boolean('is_main')->default(false);
            $table->string('level')->nullable();
//            $table->string('training_type');
            $table->string('exam_type')->nullable();
            $table->string('score')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
            $table->foreign('language_id')->references('plang_id')->on('personnel_langs')->restrictOnDelete();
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
