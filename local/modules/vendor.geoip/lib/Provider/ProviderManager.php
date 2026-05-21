<?php

namespace Vendor\Geoip\Provider;

use Psr\Log\LoggerInterface;
use Vendor\Geoip\Dto\GeoIpResultDto;

class ProviderManager
{
    public function __construct(
        protected array $providers,
        protected LoggerInterface $logger
    ) {}

    public function getData(string $ip): GeoIpResultDto
    {
        foreach ($this->providers as $provider) {

            try {

                return $provider->getData($ip);

            } catch (\Throwable $e) {

                $this->logger->warning(
                    $provider->getName() . ' failed',
                    [
                        'message' => $e->getMessage()
                    ]
                );
            }
        }

        throw new \Exception('All providers failed');
    }
}