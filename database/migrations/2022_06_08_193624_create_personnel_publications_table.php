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
        Schema::create('personnel_publications', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
            $table->integer('pub_type_id')->unsigned();
            $table->text('citation')->nullable();
            $table->tinyInteger('author_count')->nullable();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
                $table->foreign('pub_type_id')->references('id')->on('publication_types')->restrictOnDelete();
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
        Schema::dropIfExists('personnel_publications');
    }
};
