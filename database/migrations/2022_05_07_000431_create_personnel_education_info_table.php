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
            $table->integer('personnel_id')->unsigned()->nullable();
            $table->string('degree');
            $table->string('is_ongoing');
            $table->string('year_completed');
            $table->string('university');
            $table->string('faculty');
            $table->string('department');
            $table->string('program');
            $table->string('country');
            $table->foreign('personnel_id')->references('id')->on('personnel')->onDelete('SET NULL');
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
        Schema::dropIfExists('personnel_education_info');
    }
};
