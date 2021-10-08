<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClientNotiCategoryIdInClientNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('client_notifications', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->unsignedBigInteger('client_noti_category_id')->after('id')->default('');;
            } else{
                $table->unsignedBigInteger('client_noti_category_id')->after('id');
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
        Schema::table('client_notifications', function (Blueprint $table) {
            //
        });
    }
}
