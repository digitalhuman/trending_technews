<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameSourceToSources extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trending_news', function (Blueprint $table) {
            $table->dropColumn("source");
            $table->tinyText("sources");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trending_news', function (Blueprint $table) {
            $table->dropColumn("sources");
            $table->string("source");
        });

    }
}
