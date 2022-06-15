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
            $table->string('first_name');
            $table->string('last_name');
            // TODO: email should not be nullable
            $table->string('email')->nullable();
            $table->string('father_name');
            $table->string('gender');
            $table->string('photo');
            $table->date('birthdate');
            $table->string('birthplace_district');
            $table->string('birthplace_municipality');
            $table->string('birthplace_city');
            $table->integer('birthplace_country_id')->unsigned();
            $table->string('id_document_type');
            $table->string('id_personal_number');
            $table->string('marital_status');
            $table->string('blood')->nullable();
            $table->integer('citizenship')->unsigned();
            $table->integer('second_citizenship')->unsigned()->nullable();
            $table->string('personal_email');
            $table->string('phone');

            $table->string('father_profession', 100);
            $table->string('father_phone', 30);
            $table->string('father_current_occupation', 100);
            $table->string('mother_profession', 100);
            $table->string('mother_phone', 30);
            $table->string('mother_current_occupation', 100);
            $table->string('home_phone', 30);

            $table->string('address',100);
            $table->string('address_city',100);
            $table->string('address_district',100);
            $table->string('address_municipality',100);
            $table->integer('address_country_id')->unsigned();

            $table->string('family_address',100);
            $table->string('family_address_city',100);
            $table->string('family_address_district',100);
            $table->string('family_address_municipality',100);
            $table->integer('family_address_country_id')->unsigned();

            $table->timestamps();
            $table->foreign('birthplace_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('citizenship')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('second_citizenship')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('address_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('family_address_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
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
