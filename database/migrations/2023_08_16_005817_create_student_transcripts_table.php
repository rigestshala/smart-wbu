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
        Schema::create('student_transcripts', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id');
            $table->string('transcript_key', 200)->nullable();
            $table->string('control_number', 20)->nullable();
            $table->timestamp('issue_date');
            $table->text('data');
            $table->smallInteger('control_no_order');
            $table->enum('language', ['sq', 'en'])->default('sq');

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
        Schema::dropIfExists('student_transcripts');
    }
};
