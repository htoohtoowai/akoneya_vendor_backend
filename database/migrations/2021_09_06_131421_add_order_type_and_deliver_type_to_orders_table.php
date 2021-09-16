<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOrderTypeAndDeliverTypeToOrdersTable extends Migration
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
                $table->tinyInteger('order_type')->after('order_status')->nullable()->default(''); // to run test case with sqlite
                $table->tinyInteger('deliver_type')->after('order_type')->nullable()->default(''); // to run test case with sqlite
            } else {
                $table->tinyInteger('order_type')->after('order_status')->nullable();
                $table->tinyInteger('deliver_type')->after('order_type')->nullable();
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
