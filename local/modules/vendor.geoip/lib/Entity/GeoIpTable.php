<?php

namespace Vendor\Geoip\Entity;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;

class GeoIpTable extends DataManager
{
    public static function getTableName()
    {
        return 'vendor_geoip_cache';
    }

    public static function getMap()
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary(true)
                ->configureAutocomplete(true),

            new StringField('IP'),

            new StringField('COUNTRY'),

            new StringField('CITY'),

            new StringField('LAT'),

            new StringField('LON'),
        ];
    }
}