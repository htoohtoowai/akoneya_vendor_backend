<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBannedColumnToClientUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('client_users', function (Blueprint $table) {
            $table->boolean('is_banned')->default(0);
            $table->date('banned_start_date')->nullable();
            $table->date('banned_end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('client_users', function (Blueprint $table) {
        //     $table->dropColumn('is_banned');
        //     $table->dropColumn('banned_start_date');
        //     $table->dropColumn('banned_end_date');
        // });
    }
}
