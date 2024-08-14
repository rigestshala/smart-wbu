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
            $table->id();
            $table->string('number', 100)->nullable();
            $table->string('matriculation_number', 100)->nullable();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email');
            $table->string('father_name', 100)->nullable();
            $table->boolean('gender'); // true=male, false=female
            $table->string('photo')->nullable();
            $table->date('birthdate');
            $table->string('birthplace_district', 100)->nullable();
            $table->string('birthplace_municipality', 100)->nullable();
            $table->string('birthplace_city', 100)->nullable();
            $table->smallInteger('birthplace_country_id')->unsigned();
            $table->enum('id_document_type', ['id', 'passport']);
            $table->string('id_personal_number')->nullable();
            $table->boolean('marital_status'); // true=married, false=single
            $table->enum('blood', ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'])->nullable();
            $table->smallInteger('citizenship')->unsigned();
            $table->smallInteger('second_citizenship')->unsigned()->nullable();
            $table->string('personal_email', 100)->nullable();
            $table->string('phone', 30)->nullable();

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
            $table->smallInteger('address_country_id')->unsigned()->nullable();

            $table->string('family_address', 100)->nullable();
            $table->string('family_address_city', 100)->nullable();
            $table->string('family_address_district', 100)->nullable();
            $table->string('family_address_municipality', 100)->nullable();
            $table->smallInteger('family_address_country_id')->unsigned()->nullable();

            $table->integer('study_program_id')->unsigned();
            $table->string('matriculation_register_no', 100)->nullable();
            $table->decimal('program_fee', 10, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->integer('scholarship_id')->unsigned()->nullable();
            $table->decimal('scholarship_percent', 10, 2)->default(0);
            $table->decimal('scholarship_amount', 10, 2)->default(0);
            $table->decimal('calculated_fee', 10, 2)->default(0); // amount to be paid

            
            $table->date('reg_date');
            $table->boolean('graduated_from_beder');
            $table->enum('status', ['ongoing', 'terminated', 'on exchange', 'graduated'])->default('ongoing');

            $table->boolean('suspended')->default(false);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('birthplace_country_id')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('citizenship')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('second_citizenship')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('address_country_id')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('family_address_country_id')->references('id')->on('countries')->onDelete('SET NULL');
                $table->foreign('study_program_id')->references('id')->on('study_programs')->onDelete('SET NULL');
                $table->foreign('scholarship_id')->references('id')->on('scholarships')->onDelete('SET NULL');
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
