<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class DownloadWeatherData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $endpoint;
    private string $country = "NL";

    /**
     * Run as long as it takes
     * @var int
     */
    public int $timeout = 0;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $endpoint = "", string $country = "NL")
    {
        $this->endpoint = $endpoint;
        $this->country = $country;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $filename = sha1($this->endpoint).".csv";
        if($this->downloadFile($filename)) {

            $data = [];
            $fp = fopen("/tmp/{$filename}", "r");
            if ($fp) {
                while (!feof($fp)) {
                    $data[] = fgetcsv($fp, 2048, ",");
                }

                fclose($fp);
            }
            @unlink("/tmp/{$filename}");

            \Log::info("Download weather data for {$this->country} finished.");

            dispatch(new ProcessWeatherData($data, $this->country));
        }else{
            \Log::info("Download METAR data for country {$this->country} failed.");
            \Log::info($this->endpoint);
        }
    }

    /**
     * @param string $filename
     * @return bool
     */
    private function downloadFile(string $filename = ""): bool
    {
        \Log::info("Download started.");

        $data = @file($this->endpoint);
        if($data) {
            $fp = fopen("/tmp/{$filename}", "w+");
            if ($fp) {
                for ($i = 0; $i < count($data); $i++) {
                    fputcsv($fp, str_getcsv($data[$i]));
                }
                fclose($fp);
            }
            \Log::info("Downloaded successfully");
            return true;
        }
        return false;
    }
}
