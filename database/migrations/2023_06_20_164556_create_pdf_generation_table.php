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
        Schema::create('pdf_generation', function (Blueprint $table) {
            $table->id();
            $table->integer('course_id');
            $table->boolean('finished')->nullable();
            $table->boolean('failed')->default(false);
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('course_id')->references('id')->on('courses');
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
        Schema::dropIfExists('pdf_generation');
    }
};
