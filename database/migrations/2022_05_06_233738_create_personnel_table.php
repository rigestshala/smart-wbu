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
            $table->string('title');
            $table->string('name');
            $table->string('surname');
            $table->string('father_name');
            $table->string('birthdate');
            $table->string('birth_place');
            $table->integer('country_id')->unsigned()->nullable();
            $table->string('gender');
            $table->string('document_type')->nullable();
            $table->string('id_number')->nullable();
            $table->string('security_number')->nullable();
            $table->string('employment_type');
            $table->string('internal_phone')->nullable();
            $table->string('email');
            $table->string('office_number');
            $table->string('citizenship');
            $table->string('second_citizenship');
            $table->foreign('country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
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
        Schema::dropIfExists('personnel');
    }
};
