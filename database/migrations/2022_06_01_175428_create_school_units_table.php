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
        Schema::create('school_units', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('name', 200)->nullable();
            $table->enum('type', ['administrative', 'academic', 'council']);
            $table->boolean('is_department')->default(false);
            $table->tinyInteger('department_id')->default(0);
            $table->tinyInteger('faculty_id')->nullable();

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
        Schema::dropIfExists('school_units');
    }
};
