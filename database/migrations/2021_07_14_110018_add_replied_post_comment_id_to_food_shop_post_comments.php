<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRepliedPostCommentIdToFoodShopPostComments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('food_shop_post_comments', function (Blueprint $table) {
            $table->integer('replied_post_comment_id')->after('food_shop_post_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('food_shop_post_comments', function (Blueprint $table) {
        });
    }
}
