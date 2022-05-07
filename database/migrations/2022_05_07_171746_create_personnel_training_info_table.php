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
        Schema::create('personnel_training_info', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
            $table->string('training_type');
            $table->string('topic');
            $table->string('year_completed', 4);
            $table->string('institution');
            $table->integer('country_id')->unsigned();

            $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
            $table->foreign('country_id')->references('country_id')->on('countries')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personnel_training_info');
    }
};
