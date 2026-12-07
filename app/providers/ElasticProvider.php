<?php

namespace Skeleton\Providers;

use Phalcon\Di\DiInterface;
use Phalcon\Di\ServiceProviderInterface;
use Skeleton\Library\Elastic;

/**
 * Register ElasticSearch
 */
class ElasticProvider implements ServiceProviderInterface
{
    /**
     * @var string
     */
    protected $providerName = 'elastic';

    /**
     * @param DiInterface $di
     *
     * @return void
     */
    public function register(DiInterface $di): void
    {
        $di->setShared($this->providerName, function() {
            return new Elastic();
        });
    }
}
