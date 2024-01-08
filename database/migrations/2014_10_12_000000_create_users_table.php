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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();//TODO: ->unique()
            $table->string('password');
            $table->integer('person_id');
            $table->enum('person_type', ['App\Models\Student', 'App\Models\Personnel']);
            $table->timestamp('last_login');
            $table->boolean('notified_email');
            $table->boolean('active')->default(true);
            $table->enum('language', ['en', 'sq'])->default('en');
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
