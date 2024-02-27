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
        Schema::create('syllabus_outlines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('old_id')->nullable();
            $table->uuid('syllabus_id');
            $table->text('text')->nullable();
            $table->tinyInteger('order');

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('syllabus_id')->references('id')->on('syllabuses')->onDelete('set null');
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
        Schema::dropIfExists('syllabus_outlines');
    }
};
