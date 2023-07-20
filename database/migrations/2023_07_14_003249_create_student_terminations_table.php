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
        Schema::create('student_terminations', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id');
            $table->integer('reason_id');
            $table->date('date');
            $table->date('decision_date');
            $table->string('decision_number', 50)->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students');
                $table->foreign('reason_id')->references('id')->on('student_termination_reasons');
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
        Schema::dropIfExists('student_terminations');
    }
};
