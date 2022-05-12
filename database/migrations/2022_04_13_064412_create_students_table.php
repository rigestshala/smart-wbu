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
            $table->string('birthplace_district');
            $table->string('birthplace_municipality');
            $table->string('birthplace_city');
            $table->integer('birthplace_country_id')->unsigned()->nullable();
            $table->string('id_document_type');
            $table->string('id_personal_number');
            $table->string('marital_status');
            $table->string('blood')->nullable();
            $table->string('citizenship');
            $table->string('second_citizenship')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->timestamps();
            $table->foreign('birthplace_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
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
