<?php

use Bitrix\Main\Application;

$connection = Application::getConnection();
$connection->queryExecute("DROP TABLE IF EXISTS vendor_geoip_cache");