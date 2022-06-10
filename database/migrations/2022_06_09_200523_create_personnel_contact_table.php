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
        Schema::create('personnel_contact', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
            $table->string('personal_email');
            $table->string('address',100);
            $table->integer('post_code');
            $table->string('address_district',100);
            $table->string('address_city',100);
            $table->integer('address_country_id')->unsigned();
            $table->string('contact_number',100);

            $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
            $table->foreign('address_country_id')->references('country_id')->on('countries')->onDelete('SET NULL');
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
        Schema::dropIfExists('personnel_contact');
    }
};
