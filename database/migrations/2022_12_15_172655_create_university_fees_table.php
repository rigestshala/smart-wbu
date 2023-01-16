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
        Schema::create('university_fees', function (Blueprint $table) {
            $table->id();
            $table->integer('year_id')->unsigned();
            $table->string('study_program_type', 100);
            $table->integer('study_program_id')->unsigned();
            $table->boolean('is_beder');
            $table->integer('fee_category_id')->unsigned();
            $table->float('fee', 10, 2);

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('year_id')->references('id')->on('academic_years')->onDelete('SET NULL');
                $table->foreign('study_program_id')->references('id')->on('study_programs')->onDelete('SET NULL');
                $table->foreign('fee_category_id')->references('id')->on('fee_categories')->onDelete('SET NULL');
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
        Schema::dropIfExists('university_fees');
    }
};
