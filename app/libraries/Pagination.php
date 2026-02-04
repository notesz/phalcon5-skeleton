<?php

namespace Skeleton\Library;

use Phalcon\Di\Di;
use Phalcon\Paginator\Adapter\NativeArray as PaginatorNativeArrayAdapter;

/**
 * Pagination library.
 */
class Pagination
{
    protected $config;

    public function __construct()
    {
        $this->config = Di::getDefault()->get('config');
    }

    public function pager(array $data = [], int $page = 1): array
    {
        $paginator = new PaginatorNativeArrayAdapter([
            'data'  => $data,
            'limit' => $this->config->pagination->perpage,
            'page'  => $page,
        ]);

        $result = $paginator->paginate();

        return [
            'items' => $result->getItems(),
            'pager' => [
                'all_items_count' => $result->getTotalItems(),
                'total_pages'     => (int) \ceil($result->getTotalItems() / $this->config->pagination->perpage),
                'total_items'     => $result->getTotalItems(),
                'limit'           => $result->getLimit(),
                'first'           => $result->getFirst(),
                'previous'        => $result->getPrevious(),
                'current'         => $result->getCurrent(),
                'next'            => $result->getNext(),
                'last'            => $result->getLast()
            ]
        ];
    }
}
