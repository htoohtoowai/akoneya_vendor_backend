<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWaterPlumbingVoucherDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('water_plumbing_voucher_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voucher_master_id');
            $table->unsignedBigInteger('service_type_id')->default(0);
            $table->unsignedBigInteger('sub_service_category_id')->default(0);
            $table->string('description')->nullable();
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
        Schema::dropIfExists('water_plumbing_voucher_details');
    }
}
