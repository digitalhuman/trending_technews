<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_news', function (Blueprint $table) {
                $table->id();
                $table->string("title");
                $table->string("sources");
                $table->string("keywords");
                $table->mediumText("description");
                $table->mediumText("link");
                $table->text("img_urls");
                $table->dateTime("published_at")->index();
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('custom_news');
    }
}
