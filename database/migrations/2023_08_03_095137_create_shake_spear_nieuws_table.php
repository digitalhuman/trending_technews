<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShakeSpearNieuwsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shake_spear_nieuws', function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->text("description")->nullable();
            $table->tinyText("sources")->nullable();
            $table->tinyText("images")->nullable();
            $table->tinyText("keywords")->nullable();
            $table->string("signature")->index();
            $table->datetime("published_at")->index();
            $table->integer("views", false, true)->default(0)->index();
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
        Schema::dropIfExists('shake_spear_nieuws');
    }
}
