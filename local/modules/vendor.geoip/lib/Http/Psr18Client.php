<?php

namespace Vendor\Geoip\Http;

use GuzzleHttp\Client;
use Psr\Http\Client\ClientInterface;

class Psr18Client
{
    public static function build(): ClientInterface
    {
        return new \Http\Adapter\Guzzle7\Client(
            new Client([
                'timeout' => 5
            ])
        );
    }
}