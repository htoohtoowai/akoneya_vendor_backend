<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceCategoryIdToRatingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('ratings', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->unsignedBigInteger('service_category_id')->default(0)->after('id');
            } else {
                $table->unsignedBigInteger('service_category_id')->default(0)->after('id');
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
        Schema::table('ratings', function (Blueprint $table) {
            $table->dropColumn('service_category_id');
        });
    }
}
