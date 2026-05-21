<?php

namespace Vendor\Geoip\Helper;

class IpValidator
{
    public static function validate(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }
}