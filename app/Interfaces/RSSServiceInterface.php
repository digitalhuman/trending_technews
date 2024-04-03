<?php

namespace App\Interfaces;

interface RSSServiceInterface
{
    public function read(string $feed_url = "");
    public function readOnly(string $feed_url = "");
    
    public function process();
}