<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorInformations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_informations', function (Blueprint $table) {

            $table->id();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('vendor_group_id');
            $table->unsignedBigInteger('business_id');
            $table->string('business_logo')->nullable();
            $table->string('license_photo')->nullable();
            $table->text('warranty')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->integer('rating')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_informations');
    }
}
