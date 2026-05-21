<?php


use Bitrix\Main\Application;

$connection = Application::getConnection();

if (!$connection->isTableExists('vendor_geoip_cache')) {
    $connection->queryExecute(
        "
        CREATE TABLE vendor_geoip_cache (
            ID INT AUTO_INCREMENT PRIMARY KEY,
            IP VARCHAR(50),
            COUNTRY VARCHAR(255),
            CITY VARCHAR(255),
            LAT VARCHAR(50),
            LON VARCHAR(50)
        )
    "
    );
}