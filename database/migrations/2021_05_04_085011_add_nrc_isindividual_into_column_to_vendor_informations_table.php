<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNrcIsindividualIntoColumnToVendorInformationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vendor_informations', function (Blueprint $table) {
            $table->string('nrc')->nullable();
            $table->boolean('is_individual')->nullable();
            $table->text('introduction')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vendor_informations', function (Blueprint $table) {
            $table->dropColumn('nrc');
        });

        Schema::table('vendor_informations', function (Blueprint $table) {
            $table->dropColumn('is_individual');
        });

        Schema::table('vendor_informations', function (Blueprint $table) {
            $table->dropColumn('introduction');
        });
    }
}
