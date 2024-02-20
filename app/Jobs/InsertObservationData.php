<?php

namespace App\Jobs;

use App\Models\Observation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class InsertObservationData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private array $records = [];

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $records = [])
    {
        $this->records = $records;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        \Log::info("Inserting data. Records: ".count($this->records));

        foreach ($this->records as $record) {
            try
            {
                $obs = Observation::firstOrCreate([
                    "icao_id" => $record["icao_id"],
                    "observation_datetime" => $record["observation_datetime"],
                    "observation_year" => $record["observation_year"],
                    "observation_month" => $record["observation_month"],
                    "country_id" => $record["country_id"]
                ]);
                $obs->update($record);
            }
            catch (\Exception $err)
            {
                \Log::error($err->getMessage());
                \Log::info($err->getTraceAsString());
                \Log::info("Inserting FAILED");
                die();
            }
        }

        \Log::info("Inserting finished.");
    }
}
