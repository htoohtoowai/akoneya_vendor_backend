<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHousekeepingServiceVoucherDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('housekeeping_service_voucher_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voucher_master_id');
            $table->unsignedBigInteger('service_type_id')->default(0);
            $table->string('description')->nullable();
            $table->integer('duration')->default(0);
            $table->double('square_feet', 20, 8)->default(0.0);
            $table->double('price');
            $table->double('discount_percent')->default(0);
            $table->double('discount_amount')->default(0);
            $table->double('line_total');
            $table->boolean('free_text')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('housekeeping_service_voucher_details');
    }
}
