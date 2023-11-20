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
        Schema::create('personnel_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
            $table->tinyInteger('document_type_id')->unsigned();
            $table->boolean('exists')->default(false);

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('document_type_id')->references('id')->on('personnel_document_types')->restrictOnDelete();
                $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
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
        Schema::dropIfExists('personnel_documents');
    }
};
