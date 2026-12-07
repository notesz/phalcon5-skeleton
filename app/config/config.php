<?php

/**
 * Guard: define constants and load env if config.php is loaded outside
 * the bootstrap chain (e.g. Phalcon Migrations).
 */
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__, 2));
}
if (!defined('APP_PATH')) {
    define('APP_PATH', BASE_PATH . '/app');
}
if (empty($_ENV['ENVIRONMENT'])) {
    $dotenv = \Dotenv\Dotenv::createImmutable(BASE_PATH);
    $dotenv->load();
}

$version = file_get_contents(BASE_PATH . '/composer.json');
$version = json_decode($version, true);
$version = !empty($version['version']) ? $version['version'] : '';

$revision = '12345';

if ($_ENV['ENVIRONMENT'] === 'prod') {
    $gitHeadFile = BASE_PATH . '/.git/HEAD';
    if (\is_file($gitHeadFile)) {
        $head = \trim(\file_get_contents($gitHeadFile));
        if (\str_starts_with($head, 'ref: ')) {
            $refFile = BASE_PATH . '/.git/' . \substr($head, 5);
            $revision = \is_file($refFile) ? \substr(\trim(\file_get_contents($refFile)), 0, 7) : '';
        } else {
            $revision = \substr($head, 0, 7);
        }
    }
}


\define('VERSION', $version . (!empty($revision) ? '.' . $revision : ''));

return new \Phalcon\Config\Config([
    'project' => $_ENV['PROJECT'],

    'base_url' => $_ENV['BASE_URL'],

    'version' => $_ENV['PROJECT'] . '.' . VERSION,

    'environment' => $_ENV['ENVIRONMENT'],

    'database' => [
        'adapter'  => 'mysql',
        'host'     => $_ENV['DATABASE_MASTER_HOST'],
        'username' => $_ENV['DATABASE_MASTER_USER'],
        'password' => $_ENV['DATABASE_MASTER_PASS'],
        'dbname'   => $_ENV['DATABASE_MASTER_NAME'],
        'charset'  => 'utf8mb4'
    ],

    'database_slave' => [
        'adapter'  => 'mysql',
        'host'     => $_ENV['DATABASE_SLAVE_HOST'],
        'username' => $_ENV['DATABASE_SLAVE_USER'],
        'password' => $_ENV['DATABASE_SLAVE_PASS'],
        'dbname'   => $_ENV['DATABASE_SLAVE_NAME'],
        'charset'  => 'utf8mb4'
    ],

    'database_log' => [
        'enable' => true
    ],

    'application' => [
        'modules'             => \explode(',', $_ENV['MODULES']),
        'appDir'              => APP_PATH . '/',
        'viewsDir'            => [
            'layout'     => APP_PATH . '/common/views/',
            'components' => APP_PATH . '/common/views/components/',
        ],
        'modelsDir'           => APP_PATH . '/common/models/',
        'controllersDir'      => APP_PATH . '/common/controllers/',
        'cacheDir'            => BASE_PATH . '/cache/',
        'baseUri'             => '/',

        'migrationsDir'       => BASE_PATH . '/db/migrations/',
        'logInDb'             => true,
        'no-auto-increment'   => true,
        'skip-ref-schema'     => true,
        'skip-foreign-checks' => true,
        'migrationsTsBased'   => false
    ],

    'pagination' => [
        'key'     => 'page',
        'perpage' => 48
    ],

    'redis' => [
        'host'      => $_ENV['REDIS_HOST'],
        'port'      => $_ENV['REDIS_PORT'],
        'lifetime'  => $_ENV['REDIS_LIFETIME'],
        'keyPrefix' => '_' . $_ENV['PROJECT']
    ],

    'elastic' => [
        'host'     => $_ENV['ELASTIC_HOST'],
        'port'     => $_ENV['ELASTIC_PORT'],
        'username' => 'elastic',
        'password' => $_ENV['ELASTIC_PASSWORD']
    ],

    'session' => [
        'expire' => 3600
    ],

    'log' => [
        'dir' => BASE_PATH . '/log/',
        'format' => 'line', // line or json
        'format_line' => '[%level%] - [%date%] - %message%',
        'format_date' => 'Y-m-d H:i:s',
    ],

    'mailer' => [
        'XMailer'           => $_ENV['PROJECT'] . ' (' . $_ENV['ENVIRONMENT'] . ')',
        'senderName'        => $_ENV['MAIL_SENDER_NAME'],
        'senderEmail'       => $_ENV['MAIL_SENDER_EMAIL'],
        'smtpHost'          => $_ENV['MAIL_SMTP_HOST'],
        'smtpPort'          => $_ENV['MAIL_SMTP_PORT'],
        'smtpSecure'        => $_ENV['MAIL_SMTP_SECURE'],
        'smtpUsername'      => $_ENV['MAIL_SMTP_USER'],
        'smtpPassword'      => $_ENV['MAIL_SMTP_PASSWORD'],
        'smtpAllowSelfSigned' => ($_ENV['MAIL_SMTP_ALLOW_SELF_SIGNED'] ?? 'false') === 'true'
    ],

    'image' => [
        'size' => [
            'lgc' => [
                'width'  => 730,
                'height' => null,
                'title'  => 'Large image'
            ],
            'md'    => [
                'width'  => 320,
                'height' => 240,
                'title'  => 'Medium image'
            ],
            'square' => [
                'width'  => 300,
                'height' => 300,
                'title'  => 'Square image'
            ],
            'th' => [
                'width'  => 160,
                'height' => 120,
                'title'  => 'Thumbnail'
            ],
        ],
        'types' => [
            'gallery' => [
                'name' => 'Gallery item'
            ],
        ],
        'path' => BASE_PATH . '/data/images',
        'url'  => $_ENV['BASE_URL'] . '/i',
    ],

    'filestorage' => [
        'path' => BASE_PATH . '/data/files',
    ],

    'keycloak' => [
        'enable'        => ($_ENV['KEYCLOAK_ENABLE'] === 'true'),
        'baseUri'       => $_ENV['KEYCLOAK_SERVER_BASEURI'],
        'authServerUrl' => $_ENV['KEYCLOAK_SERVER_URL'],
        'realm'         => $_ENV['KEYCLOAK_REALM'],
        'clientId'      => $_ENV['KEYCLOAK_CLIENT_ID'],
        'clientSecret'  => $_ENV['KEYCLOAK_CLIENT_SECRET'],
        'redirectUri'   => $_ENV['KEYCLOAK_CALLBACK_URL'],
        'version'       => $_ENV['KEYCLOAK_VERSION'],
    ],

]);
