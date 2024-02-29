<?php

namespace App\Traits;

trait CreateSlugTrait
{
    /**
     * Create slug
     * @param string $data
     * @return string
     */
    public function createSlug(string $data): string
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data)));
    }
}