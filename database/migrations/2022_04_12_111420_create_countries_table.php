<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCountriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::create('countries', function (Blueprint $table){
        //     $table->bigIncrements('id');
        //     $table->string('name');
        //     $table->string('name_sh')->nullable();
        //     $table->string('nationality')->nullable();
        //     $table->string('nationality_male_sh')->nullable();
        //     $table->string('nationality_female_sh')->nullable();
        //     $table->string('nationality_sh')->nullable();
        //     $table->timestamps();
        // });
        \DB::unprepared( file_get_contents( database_path('migrations/countries.sql') ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('countries');
    }
}
