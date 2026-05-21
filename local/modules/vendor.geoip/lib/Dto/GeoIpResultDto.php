<?php

namespace Vendor\Geoip\Dto;

class GeoIpResultDto
{
    public function __construct(
        public readonly string $source,
        public readonly string $country,
        public readonly string $city,
        public readonly string $lat,
        public readonly string $lon,
    ) {}

    public function toArray(): array
    {
        return [
            'data' => [
                'source' => $this->source,
                'country' => $this->country,
                'city' => $this->city,
                'lat' => $this->lat,
                'lon' => $this->lon,
            ]
        ];
    }
}