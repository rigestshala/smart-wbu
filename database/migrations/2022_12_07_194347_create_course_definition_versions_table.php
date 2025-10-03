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
            $table->string('language', 20);
            $table->enum('level', ['bachelor', 'master']);
            $table->smallInteger('department_id');
            $table->smallInteger('lecture_hour_per_week');
            $table->decimal('seminar_hour_per_week', 4, 2);
            $table->decimal('lab_hour_per_week', 4, 2);
            $table->decimal('credit', 5, 2);
            $table->decimal('ects', 5, 2);
            $table->smallInteger('start_year');
            $table->boolean('is_thesis')->default(false);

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
        Schema::dropIfExists('course_definition_versions');
    }
};
