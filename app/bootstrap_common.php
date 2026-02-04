<?php

/**
 * Common bootstrap logic shared between web and CLI.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

/**
 * Composer
 */
require BASE_PATH . '/vendor/autoload.php';

/**
 * Environment variables
 */
$dotenv = Dotenv\Dotenv::createImmutable(BASE_PATH);
$dotenv->load();
$dotenv->required(['ENVIRONMENT', 'MODULES'])->notEmpty();

/**
 * Timezone
 */
date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Europe/Budapest');

/**
 * Error reporting
 */
if ($_ENV['ENVIRONMENT'] === 'dev') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
