<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsIndividualAndCodeInSubServiceCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName(); 
        Schema::table('sub_service_categories', function (Blueprint $table)  use ($driver) {
            if ('sqlite' === $driver) {
                $table->boolean('is_individual')->default(''); 
                $table->boolean('code')->default(''); 
            } else {
                $table->boolean('is_individual')->nullable();
                $table->boolean('code')->nullable();
            }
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
            //
        });
    }
}
