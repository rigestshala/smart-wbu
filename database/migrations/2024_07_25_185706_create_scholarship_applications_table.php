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
        Schema::create('scholarship_applications', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 50);
            $table->string('last_name', 50);
            $table->string('email', 50);
            $table->string('phone', 30)->nullable();
            $table->string('city', 50)->nullable();
            $table->string('school_name', 100)->nullable();
            $table->float('school_average')->nullable();
            $table->string('interested_program_ids');
            $table->string('interested_scholarship');
            $table->text('applicant_message')->nullable();
            $table->boolean('is_albanian')->default(true);
            $table->tinyInteger('status')->default(1)->comment("1=>pending, 2=>approved, 3=>rejected");
            $table->boolean('applicant_contacted')->default(false);
            $table->text('admission_note')->nullable();
            $table->unsignedSmallInteger('country_id')->nullable();
            $table->unsignedSmallInteger('scholarship_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('country_id')->references('id')->on('countries')->restrictOnDelete();
            $table->foreign('scholarship_id')->references('id')->on('scholarships')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scholarship_applications');
    }
};
