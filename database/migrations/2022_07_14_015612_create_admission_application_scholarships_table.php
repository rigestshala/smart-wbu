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
        Schema::create('admission_application_scholarships', function (Blueprint $table) {
            $table->id();
            $table->integer('admission_application_id');
            $table->integer('scholarship_id');
            
            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('admission_application_id')->references('id')->on('admission_applications');
                $table->foreign('scholarship_id')->references('id')->on('admission_scholarship_types');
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
        Schema::dropIfExists('admission_application_scholarships');
    }
};
