<?php

namespace App\Providers;

use App\Interfaces\RSSServiceInterface;

class RSSServiceProvider implements RSSServiceInterface
{
    private RSSServiceInterface $service;

    public function __construct(RSSServiceInterface $service)
    {
        $this->service = $service;
    }

    /**
     * Read and process the articles
     * @return mixed
     */
    public function read(string $feed_url = "")
    {
        return $this->service
            ->read()
            ->process();
    }

    /**
     * @param string $feed_url
     * @return mixed
     */
    public function readOnly(string $feed_url = "")
    {
        return $this->service
            ->read();
    }

    public function process()
    {
        // TODO: Implement process() method.
    }
}