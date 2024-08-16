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
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('year_id')->nullable();
            $table->string('name', 100);
            $table->string('name_en', 100);
            $table->tinyInteger('percentage')->nullable();
            $table->tinyInteger('category')->nullable()->comment("1=>Excellence, 2=>Institutional, 3=>Social, 4=>Talent, 5=>Motivational");
            $table->tinyInteger('order')->nullable();
            $table->boolean('active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('year_id')->references('id')->on('academic_years')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scholarships');
    }
};
