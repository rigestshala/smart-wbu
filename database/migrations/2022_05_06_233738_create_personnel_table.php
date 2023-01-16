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
            $table->string('first_name');
            $table->string('last_name');
            $table->string('father_name')->nullable();
            $table->date('birthdate');
            $table->string('birthplace_city')->nullable();
            $table->integer('birthplace_country_id')->unsigned()->nullable();
            $table->boolean('gender');
            $table->string('photo')->nullable();
            $table->string('id_document_type');
            $table->string('id_personal_number')->nullable();
            $table->string('security_number')->nullable();
            $table->boolean('employment_type');
            $table->string('internal_phone')->nullable();
            $table->string('email');
            $table->string('office_number')->nullable(); // TODO: make offices it's own table
            $table->integer('citizenship')->unsigned()->nullable();
            $table->integer('second_citizenship')->unsigned()->nullable();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('birthplace_country_id')
                    ->references('id')->on('countries')->restrictOnDelete();
                $table->foreign('citizenship')
                    ->references('id')->on('countries')->restrictOnDelete();
                $table->foreign('second_citizenship')
                    ->references('id')->on('countries')->onDelete('SET NULL');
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
