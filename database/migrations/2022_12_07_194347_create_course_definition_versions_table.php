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
        Schema::create('course_definition_versions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10);
            $table->string('name');
            $table->string('name_en');
            $table->smallInteger('level');
            $table->integer('department_id')->unsigned();
            $table->smallInteger('lecture_hour_per_week');
            $table->smallInteger('seminar_hour_per_week');
            $table->smallInteger('lab_hour_per_week');
            $table->decimal('credit', 5, 2);
            $table->decimal('ects', 5, 2);
            $table->smallInteger('start_year');

            $table->timestamps();
            $table->softDeletes();
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('course_definition_versions');
    }
};
