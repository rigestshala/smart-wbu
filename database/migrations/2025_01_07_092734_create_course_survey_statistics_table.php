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
        Schema::create('course_survey_statistics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_id');
            $table->decimal('mean', 5, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->unsignedSmallInteger('completed_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('course_id')->references('id')->on('courses');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('course_survey_statistics');
    }
};
