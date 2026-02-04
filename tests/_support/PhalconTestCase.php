<?php

declare(strict_types=1);

namespace Tests\_support;

use Phalcon\Di\Di;
use Phalcon\Di\FactoryDefault;
use Phalcon\Config\Config;
use PHPUnit\Framework\TestCase as PHPUnitTestCase;

/**
 * Base test case that initializes a Phalcon DI container.
 */
abstract class PhalconTestCase extends PHPUnitTestCase
{
    protected Di $di;

    protected function setUp(): void
    {
        parent::setUp();

        $this->di = new FactoryDefault();

        $this->di->setShared('config', function () {
            return new Config([
                'project'      => $_ENV['PROJECT'] ?? 'skeleton-test',
                'base_url'     => $_ENV['BASE_URL'] ?? 'http://localhost',
                'environment'  => 'test',
                'database_log' => [
                    'enable' => false,
                ],
                'mailer' => [
                    'smtpSecure'          => 'tls',
                    'smtpHost'            => 'localhost',
                    'smtpPort'            => 587,
                    'smtpUsername'         => 'test',
                    'smtpPassword'        => 'test',
                    'XMailer'             => 'test',
                    'smtpAllowSelfSigned' => false,
                ],
                'image' => [
                    'size' => [
                        'th' => ['width' => 160, 'height' => 120, 'title' => 'Thumbnail'],
                    ],
                    'types' => [
                        'gallery' => ['name' => 'Gallery item'],
                    ],
                    'path' => BASE_PATH . '/data/images',
                    'url'  => 'http://localhost/i',
                ],
                'filestorage' => [
                    'path' => BASE_PATH . '/data/files',
                ],
                'keycloak' => [
                    'enable' => false,
                ],
            ]);
        });

        Di::setDefault($this->di);
    }

    protected function tearDown(): void
    {
        Di::reset();
        parent::tearDown();
    }
}
