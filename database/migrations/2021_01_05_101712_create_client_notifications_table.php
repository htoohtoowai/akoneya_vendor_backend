<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('client_notifications')) {
            Schema::create('client_notifications', function (Blueprint $table) {
                $table->id();
                $table->text('title');
                $table->text('body')->nullable();
                $table->unsignedBigInteger('client_user_id');
                $table->tinyInteger('module_code');
                $table->tinyInteger('type')->default(0);
                $table->json('data');
                $table->boolean('is_sent')->default(0);
                $table->timestamp('created_at');
                $table->index(['client_user_id','module_code']);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('client_notifications');
    }
}
