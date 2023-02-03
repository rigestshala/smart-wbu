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
        Schema::create('student_card_applications', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->string('city')->nullable();
            $table->string('municipality_unit')->nullable();
            $table->string('street')->nullable();

            $table->timestamps();
            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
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
        Schema::dropIfExists('student_card_applications');
    }
};
