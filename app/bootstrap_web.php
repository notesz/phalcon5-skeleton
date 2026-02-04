<?php

/**
 * Bootstrap for web.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */

use Phalcon\Di\FactoryDefault;
use Phalcon\Mvc\Application;
use Phalcon\Di\ServiceProviderInterface;

ini_set('memory_limit', '512M');

require __DIR__ . '/bootstrap_common.php';

try {

    /**
     * The FactoryDefault Dependency Injector automatically registers the services that
     * provide a full stack framework. These default services can be overidden with custom ones.
     */
    $di = new FactoryDefault();

    /**
     * Include web environment specific services
     */
    require APP_PATH . '/config/services_web.php';

    /**
     * Include Autoloader
     */
    require APP_PATH . '/config/loader.php';

    /**
     * Handle the request
     */
    $application = new Application($di);

    /**
     * Register application modules
     */
    $registerModules = [];
    foreach (explode(',', $_ENV['MODULES']) as $item) {
        $registerModules[$item] = ['className' => '\Skeleton\Modules\\' . \ucfirst($item) . '\Module'];
    }
    $application->registerModules($registerModules);

    /**
     * Register application providers
     */
    $providers = require APP_PATH . '/config/providers.php';
    $providers = $providers['web'];
    foreach ($providers as $providerClass) {
        /** @var ServiceProviderInterface $provider */
        $provider = new $providerClass;
        $provider->register($di);
    }

    /**
     * Get config service for use in inline setup below
     */
    $config = $di->getConfig();

    $response = $application->handle(
        $_SERVER['REQUEST_URI']
    );

    $response->send();

} catch (\Throwable $e) {
    http_response_code(500);
    if (isset($_ENV['ENVIRONMENT']) && $_ENV['ENVIRONMENT'] === 'dev') {
        echo $e->getMessage() . '<br>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    } else {
        error_log($e->getMessage() . "\n" . $e->getTraceAsString());
        echo 'Internal Server Error';
    }
}
