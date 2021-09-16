<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDisableStatusAndStockOutStatusToFoodMenusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('food_menus', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->boolean('disable_status')->after('price')->default(1); // to run test case with sqlite
                $table->boolean('stock_out_status')->after('disable_status')->default(1); // to run test case with sqlite
            } else {
                $table->boolean('disable_status')->after('price')->default(1);
                $table->boolean('stock_out_status')->after('disable_status')->default(1);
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
        Schema::table('food_menus', function (Blueprint $table) {
        });
    }
}
