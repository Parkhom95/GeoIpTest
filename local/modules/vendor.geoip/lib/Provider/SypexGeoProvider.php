<?php

namespace Vendor\Geoip\Provider;

use Vendor\Geoip\Dto\GeoIpResultDto;
use Psr\Http\Client\ClientInterface;
use GuzzleHttp\Psr7\Request;

class SypexGeoProvider implements ProviderInterface
{
    public function __construct(
        protected ClientInterface $client
    ) {}

    public function getName(): string
    {
        return 'sypex';
    }

    public function getData(string $ip): GeoIpResultDto
    {
        $request = new Request(
            'GET',
            'https://api.sypexgeo.net/json/' . $ip
        );

        $response = $this->client->sendRequest($request);

        $data = json_decode(
            $response->getBody()->getContents(),
            true
        );

        if (empty($data['city'])) {
            throw new \Exception('Sypex no data');
        }

        return new GeoIpResultDto(
            source: $this->getName(),
            country: $data['country']['name_ru'] ?? '',
            city: $data['city']['name_ru'] ?? '',
            lat: (string)($data['city']['lat'] ?? ''),
            lon: (string)($data['city']['lon'] ?? '')
        );
    }
}