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
        Schema::create('student_registration_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('student_id');
            $table->smallInteger('semester_id');
            $table->boolean('payment_status')->default(false);

            $table->timestamps();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students');
                $table->foreign('semester_id')->references('id')->on('semesters');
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
        Schema::dropIfExists('student_registration_payments');
    }
};
