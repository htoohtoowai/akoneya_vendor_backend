<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRewardExpPointHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reward_exp_point_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_user_id');
            $table->unsignedBigInteger('client_noti_service_category_id');
            $table->unsignedBigInteger('reward_exp_point_category_id');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('post_id')->nullable();
            $table->double('increment_exp_point')->default(0);
            $table->double('current_exp_point')->default(0);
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
        Schema::dropIfExists('reward_exp_point_histories');
    }
}
