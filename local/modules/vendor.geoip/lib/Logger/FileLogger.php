<?php

namespace Vendor\Geoip\Logger;

use Psr\Log\AbstractLogger;

class FileLogger extends AbstractLogger
{
    protected string $logDir;

    protected string $logFile;

    public function __construct()
    {
        $this->logDir = $_SERVER['DOCUMENT_ROOT'] . '/local/log';

        $this->logFile = $this->logDir . '/geoip.log';

        if (!is_dir($this->logDir)) {
            mkdir(
                $this->logDir,
                0777,
                true
            );
        }
    }

    public function log(
        $level,
        $message,
        array $context = []
    ): void {
        $contextString = '';

        if (!empty($context)) {
            $contextString = json_encode(
                $context,
                JSON_UNESCAPED_UNICODE
            );
        }

        file_put_contents(
            $this->logFile,
            sprintf(
                "[%s] [%s] %s %s\n",
                date('Y-m-d H:i:s'),
                strtoupper($level),
                $message,
                $contextString
            ),
            FILE_APPEND
        );
    }
}