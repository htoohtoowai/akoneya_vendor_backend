<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMmNameAndZhNameToAirconPowers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('aircon_powers', function (Blueprint $table) {
            $table->text('mm_name')->after('name')->nullable();
            $table->text('zh_name')->after('mm_name')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('aircon_powers', function (Blueprint $table) {
            $table->dropColumn('mm_name');
        });

        Schema::table('aircon_powers', function (Blueprint $table) {
            $table->dropColumn('zh_name');
        });
    }
}
