<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectricalServiceQuotationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electrical_service_quotation_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quotation_id');
            $table->unsignedBigInteger('service_type_id');
            $table->unsignedBigInteger('sub_service_category_id');
            $table->unsignedBigInteger('building_type_id');
            $table->unsignedBigInteger('electrical_service_category_id')->nullable();
            $table->text('note')->nullable();
            $table->integer('quantity');
            $table->double('price')->nullable();
            $table->double('discount_percent')->default(0);
            $table->double('discount_amount')->default(0);
            $table->double('total_price')->default(0);
            $table->boolean('is_free_text')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('electrical_service_quotation_details');
    }
}
