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
        Schema::create('student_document_types', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('name', 100);
            $table->string('name_en', 100);
            $table->boolean('is_required'); //true for all, false for special cases
            $table->enum('program_type', ['bachelor', 'master']); 
            $table->boolean('is_active')->default(false);
            $table->smallInteger('order')->nullable();
            $table->date('valid_from');
            $table->date('valid_to');
            $table->boolean('check_valid_date');
            $table->string('match_code', 30)->nullable();
            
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
        Schema::dropIfExists('student_document_types');
    }
};
