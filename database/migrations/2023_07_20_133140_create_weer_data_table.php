<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWeerDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('observations', function (Blueprint $table) {
            $table->id();
            $table->string("city")->nullable()->index();
            $table->integer("icao_id", false, true)
                ->default(0)
                ->index();
            $table->dateTime("observation_datetime")->index();
            $table->unsignedInteger("observation_year", false)->index();
            $table->unsignedInteger("observation_month", false)->index();
            $table->decimal("actual_temp", "5", "2")->nullable();
            $table->decimal("latitude", "9", "6")->nullable();
            $table->decimal("longitude", "9", "6")->nullable();
            $table->decimal("max_temp", "5", "2")->nullable();
            $table->decimal("wind_dir", "5", "2")->nullable();
            $table->decimal("wind_spd", "5", "2")->nullable();
            $table->decimal("elevation", "5", "2")->nullable();
            $table->decimal("avg_temp", "5", "2")->nullable();
            $table->decimal("participation", "5", "2")->default(0.00)->nullable();
            $table->decimal("wind_gust", "5", "2")->nullable();
            $table->integer("country_id", false, true)
                ->default(0)
                ->index();
            $table->timestamps();
            $table->softDeletes();
        });

        \DB::statement(\DB::raw("
            ALTER TABLE `observations`
            ADD INDEX `country_icao_observation` (`icao_id` ASC, `country_id` ASC, `observation_datetime` DESC);
            ")
        );
        \DB::statement(\DB::raw("
                ALTER TABLE `observations`
                DROP INDEX `observations_observation_datetime_index` ,
                ADD INDEX `observations_datetime_index` (`observation_datetime` DESC);
            ")
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('observations');
    }
}
