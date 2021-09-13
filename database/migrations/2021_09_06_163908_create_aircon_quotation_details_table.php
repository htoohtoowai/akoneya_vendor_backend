<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAirconQuotationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aircon_quotation_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quotation_id');
            $table->integer('service_type_id');
            $table->string('description');
            $table->integer('quantity');
            $table->double('price');
            $table->double('line_total');
            $table->double('discount_percent');
            $table->double('discount_amount');
            $table->unsignedBigInteger('aircon_type_id');
            $table->unsignedBigInteger('aircon_power_id');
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
        Schema::dropIfExists('aircon_quotation_details');
    }
}
