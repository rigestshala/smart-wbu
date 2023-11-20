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
            $table->string('personal_email')->nullable();
            $table->text('address')->nullable();
            $table->string('post_code', 30)->nullable();
            $table->string('address_district', 50)->nullable();
            $table->string('address_city', 50)->nullable();
            $table->smallInteger('address_country_id')->unsigned()->nullable();
            $table->string('contact_number', 30)->nullable();
            $table->enum('type', ['residence', 'permanent']);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
                $table->foreign('address_country_id')->references('id')->on('countries')->onDelete('SET NULL');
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
        Schema::dropIfExists('personnel_contact');
    }
};
