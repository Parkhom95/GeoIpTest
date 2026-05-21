<?php

namespace Vendor\Geoip\Provider;

use Vendor\Geoip\Dto\GeoIpResultDto;

interface ProviderInterface
{
    public function getName(): string;

    public function getData(string $ip): GeoIpResultDto;
}