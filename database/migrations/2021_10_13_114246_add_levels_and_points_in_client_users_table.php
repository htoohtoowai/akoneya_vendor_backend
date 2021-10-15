<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLevelsAndPointsInClientUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $driver = Schema::connection($this->getConnection())->getConnection()->getDriverName();
        Schema::table('client_users', function (Blueprint $table) use ($driver) {
            if ('sqlite' === $driver) {
                $table->double('exp_point')->after('point')->default('');
                $table->unsignedBigInteger('member_level_id')->nullable()->default('');
                $table->unsignedBigInteger('exp_level_id')->nullable()->default('');
            }else{
                $table->double('exp_point')->after('point')->default(0);
                $table->unsignedBigInteger('member_level_id')->nullable();
                $table->unsignedBigInteger('exp_level_id')->nullable();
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
        Schema::table('client_users', function (Blueprint $table) {
            //
        });
    }
}
