<?php

namespace Skeleton\Modules\Test\Controllers;

/**
 * XLS controller.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class XlsController extends \Skeleton\Modules\Test\Controllers\ControllerBase
{
    public function initialize(): void
    {
        parent::initialize();
    }

    public function indexAction()
    {
    }

    public function generateAction()
    {
        /** @var \Skeleton\Library\Xls $xls */
        $xls = $this->getDI()->getXls();

        // Set title
        $title = 'XLS example';
        $xls->setTitle($title);

        // Header
        $xls->addRow([
            'Title',
            'Email',
            'Author',
            'Publication date'
        ]);

        // Data
        $xls->addRow([
            'Lorem ipsum',
            'john@example.com',
            'John Smith',
            '2024-01-10 12:30:00'
        ]);
        $xls->addRow([
            'Dolor sit amet',
            'john@example.com',
            'John Smith',
            '2024-04-06 23:23:00'
        ]);
        $xls->addRow([
            'Maecenas aliquam lectus massa',
            'john@example.com',
            'John Smith',
            '2024-07-07 00:59:00'
        ]);

        // Generate and save cache file
        $cacheFilePath = $this->getDI()->getConfig()->application->cacheDir . \str_replace('-', '', \date('YmdHis')) . '.xlsx';
        $xls->save($cacheFilePath);


        // Save to filestorage
        if ($this->getDI()->getFilestorage()->add($title, $cacheFilePath) === true) {

            // Delete cache file
            \unlink($cacheFilePath);

            $result = $this->getDI()->getFilestorage()->getResult();
            $this->flash->success('Success: ' . $result['code']);

            return $this->response->redirect(
                $this->url->get([
                    'for' => 'test-filestorage-list'
                ])
            );
        } else {
            $this->flash->error($this->getDI()->getFilestorage()->getMessage());
        }

        return $this->response->redirect(
            $this->url->get([
                'for' => 'test-xls-index'
            ])
        );
    }
}
