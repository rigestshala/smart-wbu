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
        Schema::create('student_graduations', function (Blueprint $table) {
            $table->id();
            $table->integer('student_id')->unsigned();
            $table->date('thesis_defence_date')->nullable();
            $table->date('graduation_date')->nullable();
            $table->date('graduation_decision_date')->nullable();
            $table->string('graduation_decision_number', 100)->nullable();
            $table->string('graduation_diploma_no', 100)->nullable();
            $table->date('graduation_issue_date')->nullable();
            $table->boolean('graduation_is_reg_docs')->default(false)->comment('true => ok, false => not ok');
            $table->boolean('graduation_is_grad_docs')->default(false)->comment('true => ok, false => not ok');
            $table->boolean('graduation_is_finalized')->default(false)->comment('true => ok, false => not ok');
            $table->timestamp('graduation_finalized_date')->useCurrent();
            $table->string('thesis_name')->nullable();
            $table->string('thesis_name_en')->nullable();
            $table->boolean('diploma_withdrawn')->nullable()->default(false);
            $table->smallInteger('diploma_register_no')->nullable();

            $table->timestamps();
            $table->softDeletes();

            if(env('WITH_FOREIGN_KEYS')){
                $table->foreign('student_id')->references('id')->on('students')->onDelete('SET NULL');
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
        Schema::dropIfExists('student_graduations');
    }
};
