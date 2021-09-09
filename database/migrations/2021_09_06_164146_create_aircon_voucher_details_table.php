<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAirconVoucherDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aircon_voucher_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voucher_master_id');
            $table->unsignedBigInteger('service_type_id')->default(0);
            $table->string('description')->nullable();
            $table->integer('quantity');
            $table->double('price');
            $table->double('discount_percent');
            $table->double('discount_amount');
            $table->double('line_total');
            $table->boolean('is_free_text');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('aircon_voucher_details');
    }
}
