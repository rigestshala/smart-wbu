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
            $table->integer('personnel_role_id')->unsigned();
            $table->integer('school_unit_id')->unsigned();
            $table->enum('appointment_type', ['appointed', 'acting', 'ex_officio']);
            $table->boolean('is_main');
            $table->date('start_date');
            $table->date('end_date');

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('personnel_id')->references('id')->on('personnel')->onDelete('SET NULL');
                $table->foreign('personnel_role_id')->references('id')->on('personnel_roles')->onDelete('SET NULL');
                $table->foreign('school_unit_id')->references('id')->on('school_units')->onDelete('SET NULL');
            }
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
