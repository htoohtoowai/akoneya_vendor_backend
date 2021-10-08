<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMmServiceNameAndZhServiceNameToServiceTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_types', function (Blueprint $table) {
            $table->text('mm_service_name')->after('service_name')->nullable();
            $table->text('zh_service_name')->after('mm_service_name')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_types', function (Blueprint $table) {
            $table->dropColumn('mm_service_name');
        });

        Schema::table('service_types', function (Blueprint $table) {
            $table->dropColumn('zh_service_name');
        });
    }
}
