<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMmNameAndZhNameToSubServiceCategories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sub_service_categories', function (Blueprint $table) {
            $table->text('mm_name')->after('name')->nullable();
            $table->text('zh_name')->after('mm_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sub_service_categories', function (Blueprint $table) {
            $table->dropColumn('mm_name');
        });

        Schema::table('sub_service_categories', function (Blueprint $table) {
            $table->dropColumn('zh_name');
        });
    }
}
