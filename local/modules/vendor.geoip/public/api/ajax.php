<?php

use Bitrix\Main\Loader;
use Vendor\Geoip\Helper\IpValidator;
use Vendor\Geoip\Service\GeoIpService;
use Vendor\Geoip\Provider\SypexGeoProvider;
use Vendor\Geoip\Provider\IpStackProvider;
use Vendor\Geoip\Provider\ProviderManager;
use Vendor\Geoip\Http\Psr18Client;
use Vendor\Geoip\Logger\FileLogger;

require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php');

Loader::includeModule('vendor.geoip');

header('Content-Type: application/json');

$ip = trim($_POST['ip'] ?? '');
if (!IpValidator::validate($ip)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid IP address'
    ]);
    exit;
}

try {

    $client = Psr18Client::build();

    $logger = new FileLogger();

    $manager = new ProviderManager([
        new SypexGeoProvider($client),
        new IpStackProvider($client)
    ], $logger);

    $service = new GeoIpService($manager);

    $result = $service->getIpData($ip);
    echo json_encode([
        'success' => true,
        'result' => $result->toArray()
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}