<?php

/**
 * Bootstrap for cli.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */

use Phalcon\Cli\Console;
use Phalcon\Cli\Console\Exception as PhalconException;
use Phalcon\Di\FactoryDefault\Cli as CliDI;

require __DIR__ . '/bootstrap_common.php';

/**
 * The FactoryDefault Dependency Injector automatically registers the services that
 * provide a full stack framework. These default services can be overidden with custom ones.
 */
$di = new CliDI();

/**
 * Include cli environment specific services
 */
require APP_PATH . '/config/services_cli.php';

/**
 * Include Autoloader
 */
require APP_PATH . '/config/loader.php';

/**
 * Register application providers
 */
$providers = require APP_PATH . '/config/providers.php';
$providers = $providers['cli'];
foreach ($providers as $providerClass) {
    /** @var ServiceProviderInterface $provider */
    $provider = new $providerClass;
    $provider->register($di);
}

/**
 * Get config service for use in inline setup below
 */
$config = $di->getConfig();

/**
 * Create a console application
 */
$console = new Console($di);

/**
 * Register console modules
 */
$console->registerModules([
    'cli' => ['className' => 'Skeleton\Modules\Cli\Module']
]);

/**
 * Setup the arguments to use the 'cli' module
 */
$arguments = ['module' => 'cli'];

/**
 * Process the console arguments
 */
foreach ($argv as $k => $arg) {
    $arg = str_replace('-', '', $arg);

    if ($k === 1) {
        $arguments['task'] = $arg;
    } elseif ($k === 2) {
        $arguments['action'] = $arg;
    } elseif ($k >= 3) {
        $arguments['params'][] = $arg;
    }
}

try {
    $console->handle($arguments);
} catch (PhalconException $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
} catch (\Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
