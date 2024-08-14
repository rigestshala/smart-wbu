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
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->integer('admission_application_id')->unsigned();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('father_name', 100)->nullable();
            $table->boolean('gender')->comment('true=>male, false=>female');
            $table->date('birthdate');
            $table->string('birthplace_district', 100)->nullable();
            $table->string('birthplace_municipality', 100)->nullable();
            $table->string('birthplace_city', 100)->nullable();
            $table->integer('birthplace_country_id')->unsigned();
            $table->enum('id_document_type', ['id', 'passport']);
            $table->string('id_personal_number')->nullable();
            $table->boolean('marital_status')->comment('true=>married, false=>single');
            $table->enum('blood', ['A Rh+', 'A Rh-', 'B Rh+', 'B Rh-', 'AB Rh+', 'AB Rh-', '0 Rh+', '0 Rh-'])->nullable();
            $table->integer('citizenship')->unsigned();
            $table->integer('second_citizenship')->unsigned()->nullable();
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
            $table->integer('address_country_id')->unsigned()->nullable();

            $table->string('family_address', 100)->nullable();
            $table->string('family_address_city', 100)->nullable();
            $table->string('family_address_district', 100)->nullable();
            $table->string('family_address_municipality', 100)->nullable();
            $table->integer('family_address_country_id')->unsigned()->nullable();


            $table->integer('study_program_id')->unsigned();
            $table->decimal('program_fee', 10, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->integer('scholarship_id')->unsigned()->nullable();
            $table->decimal('scholarship_percent', 10, 2)->default(0);
            $table->decimal('scholarship_amount', 10, 2)->default(0);
            $table->decimal('calculated_fee', 10, 2)->default(0)->comment('amount to be paid');
            

            $table->boolean('graduated_from_beder');
            $table->boolean('is_albanian')->default(true);
            $table->string('note')->nullable();


            $table->enum('status', ['waiting', 'registered'])->default('waiting');

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('admission_application_id')->references('id')->on('admission_applications');
                $table->foreign('birthplace_country_id')->references('id')->on('countries');
                $table->foreign('citizenship')->references('id')->on('countries');
                $table->foreign('second_citizenship')->references('id')->on('countries');
                $table->foreign('address_country_id')->references('id')->on('countries');
                $table->foreign('family_address_country_id')->references('id')->on('countries');
                $table->foreign('scholarship_id')->references('id')->on('admission_scholarship_types');
                $table->foreign('study_program_id')->references('id')->on('study_programs');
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
        Schema::dropIfExists('admissions');
    }
};
