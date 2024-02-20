<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateICAOLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('icao_locations', function (Blueprint $table) {
            $table->id();
            $table->string("ICAO", 4)->index();
            $table->string("name");
            $table->decimal("latitude", "9", "6")->nullable();
            $table->decimal("longitude", "9", "6")->nullable();
            $table->decimal("elevation", "10", "2")->default(0.00)->nullable();
            $table->integer("start_year", false, true)->nullable();
            $table->integer("country_id", false, true)
                ->default(0)
                ->index();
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
        Schema::dropIfExists('icao_locations');
    }
}
