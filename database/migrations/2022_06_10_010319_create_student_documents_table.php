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
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->integer('document_type_id')->unsigned();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_available')->default(false);

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('document_type_id')->references('id')->on('student_document_types')->restrictOnDelete();
                $table->foreign('student_id')->references('id')->on('students')->restrictOnDelete();
            }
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
        Schema::dropIfExists('student_documents');
    }
};
