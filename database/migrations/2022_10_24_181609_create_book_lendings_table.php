<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book_lendings', function (Blueprint $table) {
            $table->id();
            $table->integer('borrower_id')->unsigned();
            $table->string('user_type');
            $table->string('person_name')->nullable();
            $table->integer('inventory_id')->default(0);
            $table->string('book_title')->nullable();
            $table->string('book_author')->nullable();
            $table->date('date_taken')->default(Carbon::now());
            $table->date('date_return')->nullable();
            $table->string('status')->default('taken');
            $table->boolean('is_notified')->default(false);
            $table->date('date_last_notified')->nullable();
            $table->integer('notification_count')->default(0);
            $table->string('inventory_no')->nullable();
            $table->string('user_variety')->nullable();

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
        Schema::dropIfExists('book_lendings');
    }
};
