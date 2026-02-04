<?php

declare(strict_types=1);

/**
 * Test bootstrap file.
 *
 * Initializes the testing environment:
 * - Defines path constants expected by the application
 * - Loads Composer autoloader (includes Tests\ namespace via autoload-dev)
 * - Registers Phalcon autoloader for application namespaces
 * - Environment variables are provided by phpunit.xml.dist (no .env loading)
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

require BASE_PATH . '/vendor/autoload.php';

date_default_timezone_set('Europe/Budapest');

$loader = new Phalcon\Autoload\Loader();

$loader->setNamespaces([
    'Skeleton\Common\Models'      => APP_PATH . '/common/models/',
    'Skeleton\Common\Controllers' => APP_PATH . '/common/controllers/',
    'Skeleton\Traits'             => APP_PATH . '/common/traits/',
    'Skeleton\Behaviors'          => APP_PATH . '/common/behaviors/',
    'Skeleton\Providers'          => APP_PATH . '/providers/',
    'Skeleton\Library'            => APP_PATH . '/libraries/',
    'Skeleton\Queue'              => APP_PATH . '/queue/',
]);

$loader->register();
