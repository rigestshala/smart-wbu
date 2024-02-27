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
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->integer('semester_id')->unsigned();
            $table->integer('course_id')->unsigned();
            $table->text('course_desc')->nullable();
            $table->text('course_objective')->nullable();
            $table->integer('lang_id')->unsigned()->default(1);
            $table->boolean('is_locked')->default(false);
            $table->text('basic_concepts')->nullable();
            $table->text('lecturer_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
                $table->foreign('lang_id')->references('id')->on('languages')->onDelete('set null');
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
        Schema::dropIfExists('syllabuses');
    }
};
