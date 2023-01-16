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
            $table->string('email');
            $table->string('father_name')->nullable();
            $table->boolean('gender');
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

            $table->string('address', 100)->nullable();
            $table->string('address_city', 100)->nullable();
            $table->string('address_district', 100)->nullable();
            $table->string('address_municipality', 100)->nullable();
            $table->integer('address_country_id')->unsigned()->nullable();

            $table->string('family_address', 100)->nullable();
            $table->string('family_address_city', 100)->nullable();
            $table->string('family_address_district', 100)->nullable();
            $table->string('family_address_municipality', 100)->nullable();
            $table->integer('family_address_country_id')->unsigned()->nullable();

            $table->integer('study_program_id')->unsigned();
            $table->date('reg_date');
            $table->boolean('is_graduated_beder');
            $table->string('status', 30)->default('ongoing');

            $table->decimal('discount_percent', 3, 2)->default('0.00')->nullable();
            $table->integer('scholarship_id')->unsigned()->nullable();
            $table->decimal('scholarship_percent', 5, 2)->default('0.00')->nullable();

            $table->decimal('calculated_fee', 10, 2)->nullable();
            $table->decimal('actual_fee', 10, 2)->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('birthplace_country_id')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('citizenship')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('second_citizenship')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('address_country_id')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('family_address_country_id')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('study_program_id')->references('id')->on('study_programs')->onDelete('SET NULL');
                $table->foreign('scholarship_id')->references('id')->on('admission_scholarship_types')->onDelete('SET NULL');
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
        Schema::dropIfExists('students');
    }
}
