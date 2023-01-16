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
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->integer('department_id')->unsigned();
            $table->string('name');
            $table->string('name_en');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('type', ['bachelor', 'master']);
            $table->enum('master_type', ['science', 'professional'])->nullable();
            $table->string('no')->nullable();
            $table->string('diploma_desc_file')->nullable();
            $table->smallInteger('ects_total');
            $table->string('qualification_level')->nullable();
            
            
            $table->softDeletes();
            $table->timestamps();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('department_id')->references('id')->on('departments');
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
        Schema::dropIfExists('study_programs');
    }
};
