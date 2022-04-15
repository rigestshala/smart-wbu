<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('surname');
            $table->string('father_name');
            $table->string('gender');
            $table->string('birthdate');
            $table->string('birth_place');
            $table->integer('country_id')->unsigned()->nullable();
            $table->string('document_type');
            $table->string('personal_number');
            $table->string('status');
            $table->string('blood')->nullable();
            $table->string('citizenship');
            $table->string('second_citizenship')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->timestamps();
            $table->foreign('country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
}
