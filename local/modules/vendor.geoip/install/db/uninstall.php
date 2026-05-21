<?php

use Bitrix\Main\Application;

$connection = Application::getConnection();

if ($connection->isTableExists('vendor_geoip_cache')) {
    $connection->dropTable('vendor_geoip_cache');
}