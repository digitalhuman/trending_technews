<?php

namespace App\Traits;

trait CleanStringTrait
{
    /**
     * @param string $input
     * @return string
     */
    private function cleanString(string $input): string
    {
        //Remove GPT tekst
        $input = str_replace($this->remove_tekst, "", $input);

        return trim(str_replace([
            '"',
            "]",
            "[",
            "'",
            "\\",
            "/",
            "+",
            "=",
            "&",
            "%",
            "(",
            ")",
            "?"
        ], " ", $input));
    }
}
