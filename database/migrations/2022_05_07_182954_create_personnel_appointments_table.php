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
        Schema::create('personnel_appointments', function (Blueprint $table) {
            $table->id();
            $table->integer('personnel_id')->unsigned();
//            $table->string('role_type');
            $table->string('position');
            $table->string('unit');
            $table->string('appointment_type');
            $table->boolean('is_main');
            $table->date('start_date');
            $table->date('end_date');

            $table->foreign('personnel_id')->references('id')->on('personnel')->restrictOnDelete();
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
        Schema::dropIfExists('personnel_appointments');
    }
};
