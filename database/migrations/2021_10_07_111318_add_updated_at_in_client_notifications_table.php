<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUpdatedAtInClientNotificationsTable extends Migration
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
                $table->boolean('deleted_status')->after('is_read')->default('');
                $table->timestamp('updated_at')->after('created_at')->nullable()->default('');
            }else{
                $table->boolean('deleted_status')->after('is_read')->default(0);
                $table->timestamp('updated_at')->after('created_at')->nullable();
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
