<?php

namespace Vendor\Geoip\Service;

use Vendor\Geoip\Entity\GeoIpTable;
use Vendor\Geoip\Dto\GeoIpResultDto;
use Vendor\Geoip\Provider\ProviderManager;

class GeoIpService
{
    public function __construct(
        protected ProviderManager $providerManager
    ) {}

    public function getIpData(string $ip): GeoIpResultDto
    {
        $cached = GeoIpTable::getList([
            'filter' => [
                '=IP' => $ip
            ]
        ])->fetch();

        if ($cached) {
            return new GeoIpResultDto(
                source: 'cache',
                country: $cached['COUNTRY'],
                city: $cached['CITY'],
                lat: $cached['LAT'],
                lon: $cached['LON']
            );
        }

        $dto = $this->providerManager->getData($ip);

        GeoIpTable::add([
            'IP' => $ip,
            'COUNTRY' => $dto->country,
            'CITY' => $dto->city,
            'LAT' => $dto->lat,
            'LON' => $dto->lon,
        ]);

        return $dto;
    }
}