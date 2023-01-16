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
        Schema::create('semester_course_registrations', function (Blueprint $table) {
            $table->id();
            $table->integer('semester_id')->unsigned();
            $table->string('study_program_type');
            $table->string('user_type');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('type')->default('registration');
            $table->boolean('is_new')->default(false);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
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
        Schema::dropIfExists('semester_course_registrations');
    }
};
