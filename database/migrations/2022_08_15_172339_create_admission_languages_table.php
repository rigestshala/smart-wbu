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
        Schema::create('admission_languages', function (Blueprint $table) {
            $table->id();
            $table->integer('admission_id')->unsigned();
            $table->integer('language_id')->unsigned();
            $table->boolean('is_native')->default(false);
            $table->string('level')->nullable();
            $table->string('exam_type')->nullable();
            $table->date('exam_date')->nullable();
            $table->string('score')->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('admission_id')->references('id')->on('admissions')->restrictOnDelete();
                $table->foreign('language_id')->references('id')->on('student_languages')->restrictOnDelete();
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
        Schema::dropIfExists('admission_languages');
    }
};
