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
        Schema::create('student_language_info', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->tinyInteger('language_id')->unsigned();
            $table->boolean('is_native')->default(false);
            $table->enum('level', \App\Models\StudentLanguageInfo::$level)->nullable();
            $table->string('exam_type', 100)->nullable();
            $table->date('exam_date')->nullable();
            $table->string('score', 100)->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->restrictOnDelete();
                $table->foreign('language_id')->references('id')->on('student_languages')->restrictOnDelete();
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
        Schema::dropIfExists('student_language_info');
    }
};
