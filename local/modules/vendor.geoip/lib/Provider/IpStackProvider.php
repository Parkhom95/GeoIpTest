<?php

namespace Vendor\Geoip\Provider;

use Psr\Http\Client\ClientInterface;
use GuzzleHttp\Psr7\Request;
use Vendor\Geoip\Dto\GeoIpResultDto;

class IpStackProvider implements ProviderInterface
{
    private string $apiKey = 'cb204f621b5a4559944fbb6931ad6b7c';

    public function __construct(
        private readonly ClientInterface $client
    ) {}

    public function getName(): string
    {
        return 'ipstack';
    }

    public function getData(string $ip): GeoIpResultDto
    {
        $request = new Request(
            'GET',
            'http://api.ipstack.com/' . $ip . '?access_key=' . $this->apiKey
        );

        $response = $this->client->sendRequest($request);

        $data = json_decode(
            $response->getBody()->getContents(),
            true
        );
        return new GeoIpResultDto(
            source: $this->getName(),
            country: $data['country_name'] ?? '',
            city: $data['city'] ?? '',
            lat: (string)($data['latitude'] ?? ''),
            lon: (string)($data['longitude'] ?? '')
        );
    }
}