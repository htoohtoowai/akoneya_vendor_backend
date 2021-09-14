<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('riders', function (Blueprint $table) {
            $table->id();
            $table->string('rider_code')->unique();
            $table->string('name');
            $table->string('login_type');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->integer("status")->default(0);
            $table->boolean('banned_status')->comment("1:banned")->default('0');
            $table->double('lat')->nullable();
            $table->double('long')->nullable();
            $table->timestamp('created_at');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('riders');
    }
}
