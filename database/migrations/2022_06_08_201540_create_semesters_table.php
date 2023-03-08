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
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->integer('year_id')->unsigned();
            $table->string('name');
            $table->string('name_en');
            $table->smallInteger('number');
            $table->date('start_date_bachelor');
            $table->date('end_date_bachelor');
            $table->date('start_date_master');
            $table->date('end_date_master');
            $table->integer('week_count')->unsigned();
            $table->enum('type', ['normal', 'summer', 'other']);

            $table->softDeletes();
            $table->timestamps();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('year_id')->references('id')->on('academic_years');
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
        Schema::dropIfExists('semesters');
    }
};
