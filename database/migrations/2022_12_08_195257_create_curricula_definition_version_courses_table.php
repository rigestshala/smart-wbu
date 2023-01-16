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
        Schema::create('curricula_definition_version_courses', function (Blueprint $table) {
            $table->id();
            $table->integer('curricula_definition_version_id')->unsigned();
            $table->integer('course_definition_version_id')->unsigned()->nullable();
            $table->smallInteger('semester')->nullable();
            $table->string('type');

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('curricula_definition_version_id')->references('id')->on('curricula_definition_versions')->onDelete('set null');
                $table->foreign('course_definition_version_id')->references('id')->on('course_definition_versions')->onDelete('set null');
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
        Schema::dropIfExists('curricula_definition_version_courses');
    }
};
