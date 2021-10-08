<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBuildingTypeIdAndDirectionToAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('addresses', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->integer('building_type_id')->after('customer_id')->nullabel()->default(''); // to run test case with sqlite
                $table->string('direction')->after('long')->nullabel()->default(''); // to run test case with sqlite
            } else {
                $table->integer('building_type_id')->after('customer_id')->nullabel();
                $table->string('direction')->after('long')->nullabel();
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
        Schema::table('addresses', function (Blueprint $table) {
        });
    }
}
