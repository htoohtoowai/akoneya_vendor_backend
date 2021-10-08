<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeleveryFeeColoumToOrder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('orders', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->double('delivery_fee', 8, 2)->nullabel()->default(''); // to run test case with sqlite
            } else {
                $table->double('delivery_fee', 8, 2)->nullabel()->default(0);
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
        Schema::table('orders', function (Blueprint $table) {
        });
    }
}
