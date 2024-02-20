<?php

namespace App\Traits;

trait FixHtmlTrait
{
    /**
     * Fix HTML
     * @param string $input
     * @return string
     */
    public function fix_html(string $input): string
    {
        $input = mb_convert_encoding($input, "UTF-8");
        $config = [
            "indent" => 2,
            "fix-bad-comments" => true,
            "fix-uri" => true,
            "output-xhtml" => true,
            "clean" => true,
            "markup" => true,
            "force-output" => false,
            "fix-backslash" => true,
            "show-errors" => false,
            "show-body-only" => false
        ];
        $tidy = new \Tidy;
        $tidy->parseString($input, $config);
        if(!$tidy->cleanRepair()){
            dd("Can't repair HTML.");
        }

        return $tidy->body()->value;
    }
}
