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
        Schema::create('student_diplomas', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->timestamp('print_date')->useCurrent();
            $table->integer('printed_by')->default(0);
            $table->text('diploma_data')->nullable();
            $table->string('diploma_no', 100)->nullable();
            $table->string('filename', 200)->nullable();
            $table->string('filepath', 200)->nullable();
            $table->string('upassword', 200)->nullable(); // user pdf password for print 
            $table->string('opassword', 200)->nullable(); // owner pdf password for edit

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students');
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
        Schema::dropIfExists('student_diplomas');
    }
};
