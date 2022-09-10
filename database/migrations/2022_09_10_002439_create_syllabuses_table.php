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
        Schema::create('syllabuses', function (Blueprint $table) {
            $table->id();
            $table->integer('semester_id')->unsigned();
            $table->integer('course_id')->unsigned();
            $table->integer('section_order')->default(1);
            $table->text('course_desc')->nullable();
            $table->text('course_objective')->nullable();
            $table->integer('syllabus_lang_id')->unsigned()->default(0);
            $table->boolean('is_locked')->default(0);
            $table->text('basic_concepts')->nullable();
            $table->text('lecturer_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
            $table->foreign('syllabus_lang_id')->references('id')->on('languages')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('syllabuses');
    }
};
