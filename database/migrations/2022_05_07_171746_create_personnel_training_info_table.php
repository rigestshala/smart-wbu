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
            $table->string('type')->nullable();
            $table->string('topic', 300)->nullable();
            $table->string('year_completed', 4);
            $table->string('institution')->nullable();
            $table->integer('country_id')->unsigned();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
                $table->foreign('country_id')->references('id')->on('countries')->restrictOnDelete();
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
        Schema::dropIfExists('personnel_training_info');
    }
};
