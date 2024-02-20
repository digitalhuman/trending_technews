<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationAccessTokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->dateTime("valid_to");
            $table->mediumText("access_token");
            $table->mediumText("refresh_token")->nullable();
            $table->string("platform")->nullable();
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
        Schema::dropIfExists('application_access_tokens');
    }
}
