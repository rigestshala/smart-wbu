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
        Schema::table('admissions', function (Blueprint $table) {
            $table->boolean('birthplace_zone')->default(true)->comment('true => city, false => village');
            $table->boolean('address_zone')->default(true)->comment('true => city, false => village');
            $table->string('legal_guardian_phone', 30)->nullable()->after('mother_current_occupation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->dropColumn('legal_guardian_phone');
            $table->dropColumn('address_zone');
            $table->dropColumn('birthplace_zone');
        });
    }
};
