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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->integer('faculty_id')->unsigned();
            $table->string('name');
            $table->string('name_en');
            $table->string('code');
            $table->boolean('active')->default(true);
            
            $table->softDeletes();
            $table->timestamps();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('faculty_id')->references('id')->on('faculties');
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
        Schema::dropIfExists('departments');
    }
};
