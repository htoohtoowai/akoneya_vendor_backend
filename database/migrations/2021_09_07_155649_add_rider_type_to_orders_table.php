<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRiderTypeToOrdersTable extends Migration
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
                $table->tinyInteger('rider_type')->after('deliver_type')->nullable()->default(''); // to run test case with sqlite
            } else {
                $table->tinyInteger('rider_type')->after('deliver_type')->nullable();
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
