<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TutorialMediaDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tutorial_media_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tutorial_media_id');
            $table->string('title');
            $table->string('title_mm')->nullable();
            $table->string('title_zh')->nullable();
            $table->text('description');
            $table->text('description_mm')->nullable();
            $table->text('description_zh')->nullable();
            $table->string('media_path');
            $table->tinyInteger('sequence_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tutorial_media_details');
    }
}
