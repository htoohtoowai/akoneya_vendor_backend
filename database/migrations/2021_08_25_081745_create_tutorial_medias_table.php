<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTutorialMediasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tutorial_medias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tutorial_category_id');
            $table->string('title');
            $table->string('title_mm')->nullable();
            $table->string('title_zh')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->integer('media_type')->comment("1:image,2:video");
            $table->string('media_path')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tutorial_medias');
    }
}
