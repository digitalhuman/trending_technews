<?php

namespace App\Traits;

trait WriteArticleTrait
{
    use AskGPTTrait;

    /**
     * Write article from text / html-body
     * @param string $body
     * @return mixed
     */
    protected function writeArticle(string $body)
    {
        $question = "Schrijf een korte SEO vriendelijke samenvatting van de volgende tekst in het Nederlands. ";
        $question .= "Let goed op het correct gebruiken van hoofdletters, kleine letters, leestekens, spelling en grammatica. ";
        $question .= "Bedenk er direct een goede titel bij, inclusief 5 unieke SEO keywords. ";
        $question .= "Geef je response terug als een JSON, zonder verdere tekst of andere toevoegingen. Gebruik ";
        $question .= "de volgende keys in de JSON structuur: title, body, keywords. Hier is de tekst: %s";

        $result = $this->askChatGPT(
            sprintf($question, $body)
        );
        $clean_result = str_replace(['```json', '```'], "", $result);

        return json_decode($clean_result, true);

    }
}