<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_course_registration_messages', function (Blueprint $table) {
            $table->id();
            $table->integer('student_course_reg_id');
            $table->enum('message_from', ['student', 'advisor']);
            $table->text('message')->nullable();
            $table->enum('message_status', ['approved', 'waiting', 'rejected']);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_course_reg_id')->references('id')->on('student_course_registrations')->onDelete('set null');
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
        Schema::dropIfExists('student_course_registration_messages');
    }
};
