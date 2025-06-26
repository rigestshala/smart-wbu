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
        Schema::create('admission_applications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('surname');
            $table->string('city')->nullable();
            $table->string('school')->nullable();
            $table->float('average')->nullable();
            $table->string('phone')->nullable();
            $table->string('email');
            $table->boolean('is_albanian')->default(true);
            $table->string('status')->default('waiting');
            $table->boolean('visit')->nullable();
            $table->json('documents')->nullable();

            $table->softDeletes();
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
        Schema::dropIfExists('admission_applications');
    }
};


