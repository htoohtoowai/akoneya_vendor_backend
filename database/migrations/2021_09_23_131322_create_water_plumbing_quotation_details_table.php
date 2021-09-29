<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWaterPlumbingQuotationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('water_plumbing_quotation_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quotation_id');
            $table->unsignedBigInteger('service_type_id');
            $table->unsignedBigInteger('sub_service_category_id');
            $table->string('description')->nullable();
            $table->double('price')->nullable();
            $table->double('discount_percent')->default(0);
            $table->double('discount_amount')->default(0);
            $table->double('line_total')->default(0);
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
        Schema::dropIfExists('water_plumbing_quotation_details');
    }
}
