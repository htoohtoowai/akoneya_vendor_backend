<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique()->nullable();
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('service_category_id');
            $table->date('desire_date');
            $table->time('desire_time');
            $table->integer('order_status')->default(0);
            $table->string('phone');
            $table->text('address');
            $table->unsignedBigInteger('zone_id');
            $table->unsignedBigInteger('township_id');
            $table->double('point')->default(0);
            $table->double('reward_point')->default(0);
            $table->double('total_price')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
