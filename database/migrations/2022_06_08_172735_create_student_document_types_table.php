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
            $table->id();
            $table->string('name');
            $table->integer('is_required');
            $table->integer('program_type_id');
            $table->date('valid_from');
            $table->date('valid_to');
            $table->integer('check_valid_date');
            $table->string('match_code')->nullable();
            $table->timestamps();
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
