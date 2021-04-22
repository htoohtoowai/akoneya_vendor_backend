<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAirconServiceOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aircon_service_order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('service_price_id');
            $table->integer('duration')->nullable();
            $table->text('note')->nullable();
            $table->unsignedBigInteger('aircon_type_id');
            $table->unsignedBigInteger('aircon_power_id');
            $table->integer('quantity');
            $table->double('price')->nullable();
            $table->double('total_price')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('aircon_service_order_details');
    }
}
