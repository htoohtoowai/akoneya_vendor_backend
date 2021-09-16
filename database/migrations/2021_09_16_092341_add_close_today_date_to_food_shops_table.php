<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCloseTodayDateToFoodShopsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('food_shops', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->date('close_today_date')->after('close_end_date')->nullable()->default('');
            }else{
                $table->date('close_today_date')->after('close_end_date')->nullable();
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
        Schema::table('food_shops', function (Blueprint $table) {
            //
        });
    }
}
