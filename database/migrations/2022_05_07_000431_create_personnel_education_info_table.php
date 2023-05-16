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
        Schema::create('personnel_education_info', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
            $table->enum('degree', ['bachelor', 'master', 'phd'])->nullable();
            $table->boolean('is_ongoing');
            $table->smallInteger('year_completed')->nullable();
            $table->string('university')->nullable();
            $table->string('faculty')->nullable();
            $table->string('department')->nullable();
            $table->string('program')->nullable();
            $table->smallInteger('country_id')->unsigned();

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
        Schema::dropIfExists('personnel_education_info');
    }
};
