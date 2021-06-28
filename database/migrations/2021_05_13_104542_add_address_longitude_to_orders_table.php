<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddressLongitudeToOrdersTable extends Migration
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
                $table->double('address_longitude')->after('is_individual')->default('');
            }
            else{
                $table->double('address_longitude')->nullable()->after('is_individual');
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
            $table->dropColumn('address_latitude');
        });
    }
}
