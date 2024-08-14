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
        Schema::create('personnel', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 100);
            $table->string('father_name', 100)->nullable();
            $table->date('birthdate');
            $table->string('birthplace_city', 100)->nullable();
            $table->smallInteger('birthplace_country_id')->unsigned();
            $table->boolean('gender');
            $table->string('photo')->nullable();
            $table->enum('id_document_type', ['id', 'passport']);
            $table->string('id_personal_number', 100)->nullable();
            $table->string('security_number', 100)->nullable();
            $table->boolean('employment_type')->default(true); //true => full time, false => part time
            $table->string('internal_phone', 30)->nullable();
            $table->string('personal_email', 100)->nullable();
            $table->string('office_number', 20)->nullable(); // TODO: make offices it's own table
            $table->smallInteger('citizenship')->unsigned();
            $table->smallInteger('second_citizenship')->unsigned()->nullable();
            $table->text('bio')->nullable();
            $table->text('bio_en')->nullable();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('birthplace_country_id')->references('id')->on('countries')->restrictOnDelete();
                $table->foreign('citizenship')->references('id')->on('countries')->restrictOnDelete();
                $table->foreign('second_citizenship')->references('id')->on('countries')->onDelete('SET NULL');
            }

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personnel');
    }
};
