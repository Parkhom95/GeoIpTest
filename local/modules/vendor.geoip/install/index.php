<?php

use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\UrlRewriter;

class vendor_geoip extends CModule
{
    public $MODULE_ID = 'vendor.geoip';
    public $MODULE_NAME = 'Vendor GeoIP';
    public $MODULE_DESCRIPTION = 'GeoIP search module';
    public $PARTNER_NAME = 'Vendor';
    public $PARTNER_URI = 'https://vendor.ru';

    public function __construct()
    {
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
        $this->InstallFiles();
    }

    public function DoUninstall()
    {
        ModuleManager::unRegisterModule($this->MODULE_ID);
        $this->UnInstallDB();
    }

    public function InstallDB()
    {
        include __DIR__ . '/db/install.php';
    }

    public function UnInstallDB()
    {
        include __DIR__ . '/db/uninstall.php';
    }

    /**
     * @throws ArgumentNullException
     */
    public function InstallFiles()
    {
        $siteId = \CSite::GetDefSite();

        UrlRewriter::add($siteId, [
            "CONDITION" => "#^/geoip/api/#",
            "RULE" => "",
            "ID" => "",
            "PATH" => "/local/modules/vendor.geoip/public/api/ajax.php"
        ]);

        UrlRewriter::add($siteId, [
            "CONDITION" => "#^/geoip/#",
            "RULE" => "",
            "ID" => "",
            "PATH" => "/local/modules/vendor.geoip/public/geoip/index.php"
        ]);
    }

}