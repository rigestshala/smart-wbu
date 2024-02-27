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
        Schema::create('course_references', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->integer('course_id')->unsigned();
            $table->integer('semester_id')->unsigned();
            $table->text('reference')->nullable();
            $table->tinyInteger('order');

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
                $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('set null');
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
        Schema::dropIfExists('course_references');
    }
};
