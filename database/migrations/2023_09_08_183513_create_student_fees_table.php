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
        Schema::create('student_fees', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('student_id');
            $table->unsignedSmallInteger('year_id');
            $table->decimal('scholarship_percent', 5, 2)->nullable()->default(0);
            $table->decimal('scholarship_amount', 7, 2)->nullable()->default(0);
            $table->decimal('official_amount', 7, 2)->nullable()->default(0); //regular registration fee
            $table->decimal('total_amount', 7, 2)->nullable()->default(0);
            $table->decimal('remaining_amount', 7, 2)->nullable()->default(0);
            $table->decimal('extra_amount', 7, 2)->nullable()->default(0); //total of extra payments such as summer school

            $table->decimal('discount_percent', 5, 2)->default(0); //old BIS legacy
            $table->decimal('discount_amount', 7, 2)->default(0); //old BIS legacy

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students');
                $table->foreign('year_id')->references('id')->on('academic_years');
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
        Schema::dropIfExists('student_fees');
    }
};
