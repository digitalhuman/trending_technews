<?php

namespace App\Console\Commands;

use App\Models\ShakeSpearNieuws;
use App\Models\TrendingNews;
use App\Traits\CleanStringTrait;
use App\Traits\GetGoogleTrendTrait;
use Illuminate\Console\Command;
use App\Traits\AskGPTTrait;
use Illuminate\Support\Facades\Http;

class AskGPT extends Command
{
    use AskGPTTrait;
    use GetGoogleTrendTrait;
    use CleanStringTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gpt:ask {question}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ask ChatGPT a question and return the result';

    private array $remove_tekst = [];

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->remove_tekst = file(storage_path("remove_tekst.txt"));
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $q_seo_description = "Herschrijf de volgende tekst in het Nederlands, letop spel- en grammatica fouten, zorg ervoor dat er ook een introductie one-liner bij zit, %s: %s";
        $end_tekst = "en retourneer het antwoord zonder extra text of andere toevoegingen";


        $this->askChatGPT(sprintf($q_seo_description,
            
            $end_tekst
        ));

        return 0;
    }
}
