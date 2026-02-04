<?php

namespace Skeleton\Library;

use Phalcon\Di\Di;
use Phalcon\Logger\Formatter\Line;
use Phalcon\Logger\Formatter\Json;
use Phalcon\Logger\Logger;
use Phalcon\Logger\Adapter\Stream;
use Phalcon\Logger\Exception;

/**
 * Log library.
 */
class Log
{
    protected $config;
    protected Logger $logger;

    /**
     * @throws Exception
     */
    public function __construct()
    {
        $this->config = Di::getDefault()->get('config');

        $logDir = $this->config->log->dir . date('Y') . '/';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }

        $formatter = match ($this->config->log->format) {
            'json' => (function () {
                $f = new Json();
                $f->setDateFormat($this->config->log->format_date);
                return $f;
            })(),
            default => (function () {
                $f = new Line();
                $f->setFormat($this->config->log->format_line);
                $f->setDateFormat($this->config->log->format_date);
                return $f;
            })(),
        };

        $adapter = new Stream(
            $logDir . $this->config->project . '.' . date('Ymd') . '.log'
        );
        $adapter->setFormatter($formatter);

        $this->logger = new Logger(
            'messages', [
                'main' => $adapter
            ]
        );
    }

    public function debug(string $string = ''): void
    {
        $this->logger->debug($string);
    }

    public function info(string $string = ''): void
    {
        $this->logger->info($string);
    }

    public function notice(string $string = ''): void
    {
        $this->logger->notice($string);
    }

    public function warning(string $string = ''): void
    {
        $this->logger->warning($string);
    }

    public function error(string $string = ''): void
    {
        $this->logger->error($string);
    }

    public function critical(string $string = ''): void
    {
        $this->logger->critical($string);
    }

    public function alert(string $string = ''): void
    {
        $this->logger->alert($string);
    }

    public function emergency(string $string = ''): void
    {
        $this->logger->emergency($string);
    }
}
