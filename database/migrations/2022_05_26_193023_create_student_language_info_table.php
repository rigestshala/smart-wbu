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
        Schema::create('student_language_info', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->string('name', 100);
            $table->boolean('is_native');
            $table->string('level', 30);
            $table->string('exam_type', 100);
            $table->date('exam_date');
            $table->integer('score')->unsigned();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_language_info');
    }
};
