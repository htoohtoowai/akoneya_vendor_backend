<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectricalServiceSurveyInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('electrical_service_survey_information', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('service_type_id');
            $table->unsignedBigInteger('sub_service_category_id');
            $table->unsignedBigInteger('building_type_id');
            $table->unsignedBigInteger('electrical_service_category_id')->nullable();
            $table->text('note')->nullable();
            $table->integer('quantity');
            $table->double('price')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('electrical_service_survey_information');
    }
}
