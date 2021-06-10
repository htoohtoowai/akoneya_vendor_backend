<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucher_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voucher_master_id');
            $table->unsignedBigInteger('service_price_id');
            $table->unsignedBigInteger('service_type_id')->default(0);
            $table->double('price');
            $table->integer('qty');
            $table->double('discount_percent')->nullable();
            $table->double('discount_amount')->nullable();
            $table->double('line_total');
            $table->string('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('voucher_details');
    }
}
