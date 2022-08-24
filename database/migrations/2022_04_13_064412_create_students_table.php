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
            $table->string('number', 100)->nullable();
            $table->string('matricullation_number', 100)->nullable();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            // TODO: email should not be nullable
            $table->string('email')->nullable();
            $table->string('father_name')->nullable();
            $table->string('gender');
            $table->string('photo')->nullable();
            $table->date('birthdate');
            $table->string('birthplace_district')->nullable();
            $table->string('birthplace_municipality')->nullable();
            $table->string('birthplace_city')->nullable();
            $table->integer('birthplace_country_id')->unsigned();
            $table->string('id_document_type');
            $table->string('id_personal_number')->nullable();
            $table->string('marital_status');
            $table->string('blood')->nullable();
            $table->integer('citizenship')->unsigned();
            $table->integer('second_citizenship')->unsigned()->nullable();
            $table->string('personal_email')->nullable();
            $table->string('phone')->nullable();

            $table->string('father_profession', 100)->nullable();
            $table->string('father_phone', 30)->nullable();
            $table->string('father_current_occupation', 100)->nullable();
            $table->string('mother_profession', 100)->nullable();
            $table->string('mother_phone', 30)->nullable();
            $table->string('mother_current_occupation', 100)->nullable();
            $table->string('home_phone', 30)->nullable();

            $table->string('address',100)->nullable();
            $table->string('address_city',100)->nullable();
            $table->string('address_district',100)->nullable();
            $table->string('address_municipality',100)->nullable();
            $table->integer('address_country_id')->unsigned()->nullable();

            $table->string('family_address',100)->nullable();
            $table->string('family_address_city',100)->nullable();
            $table->string('family_address_district',100)->nullable();
            $table->string('family_address_municipality',100)->nullable();
            $table->integer('family_address_country_id')->unsigned()->nullable();

            $table->integer('study_program_id')->unsigned();
            $table->date('reg_date');
            $table->string('reg_reason',200)->nullable();
            $table->float('reg_score', 8, 2);
            $table->boolean('is_graduated_beder');

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('birthplace_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('citizenship')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('second_citizenship')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('address_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('family_address_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
            $table->foreign('study_program_id')->references('id')->on('study_programs')->onDelete('SET NULL');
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
