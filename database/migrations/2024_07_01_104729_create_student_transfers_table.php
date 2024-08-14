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
        Schema::create('student_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedTinyInteger('transfer_type')->default(0)->comment('1 => from other university, 2 => internal transfer');
            $table->unsignedBigInteger('from_program_id')->nullable();
            $table->unsignedBigInteger('to_program_id')->nullable();
            $table->string('from_university', 250)->nullable();
            $table->string('from_faculty', 200)->nullable();
            $table->string('from_department', 200)->nullable();
            $table->string('from_program', 200)->nullable();
            $table->string('matricullation_no', 100)->nullable();
            $table->decimal('average', 6, 2)->default(0);
            $table->date('transfer_date')->nullable();
            $table->string('old_student_no', 100)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('from_program_id')->references('id')->on('study_programs')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('to_program_id')->references('id')->on('study_programs')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_transfers');
    }
};
