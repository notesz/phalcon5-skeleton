<?php

$router->add('/test/elastic', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'list'
])->setName('test-elastic-list');

$router->add('/test/elastic/info', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'info'
])->setName('test-elastic-info');

$router->add('/test/elastic/create', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'createIndex'
])->setName('test-elastic-createindex');

$router->add('/test/elastic/index', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'index'
])->setName('test-elastic-index');

$router->add('/test/elastic/{indexName:[a-z0-9_-]+}/documents', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'documents'
])->setName('test-elastic-documents');

$router->add('/test/elastic/{indexName:[a-z0-9_-]+}/document/add', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'index'
])->setName('test-elastic-document-add');

$router->add('/test/elastic/{indexName:[a-z0-9_-]+}/document/{id:[0-9]+}/delete', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'delete'
])->setName('test-elastic-document-delete');

$router->add('/test/elastic/delete/{id:[0-9]+}', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'delete'
])->setName('test-elastic-delete');

$router->add('/test/elastic/disable-disk-watermark', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'disableDiskWatermark'
])->setName('test-elastic-disable-disk-watermark');

$router->add('/test/elastic/delete-index/{indice}', [
    'namespace'  => 'Skeleton\Modules\Test\Controllers',
    'module'     => 'test',
    'controller' => 'elastic',
    'action'     => 'deleteIndex'
])->setName('test-elastic-deleteindex');
