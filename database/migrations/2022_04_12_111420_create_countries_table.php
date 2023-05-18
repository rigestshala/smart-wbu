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
        Schema::create('countries', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('name', 100)->nullable();
            $table->string('name_sh' , 100)->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('nationality_male_sh', 100)->nullable();
            $table->string('nationality_female_sh', 100)->nullable();
            $table->string('nationality_sh', 100)->nullable();
        });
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
