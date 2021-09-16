<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusAndCloseDateToFoodShopsTable extends Migration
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
                $table->date('close_start_date')->after('available_day')->nullable()->default('');
                $table->date('close_end_date')->after('close_start_date')->nullable()->default('');
                $table->integer('status')->after('close_end_date')->default(0)->default('');
            }else{
                $table->date('close_start_date')->after('available_day')->nullable();
                $table->date('close_end_date')->after('close_start_date')->nullable();
                $table->integer('status')->after('close_end_date')->default(0);
                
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
