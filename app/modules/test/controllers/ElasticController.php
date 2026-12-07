<?php

namespace Skeleton\Modules\Test\Controllers;

/**
 * Elastic controller.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class ElasticController extends \Skeleton\Modules\Test\Controllers\ControllerBase
{
    private string $indexName = 'phalcon-test';

    private \Skeleton\Library\Elastic $elastic;

    private $mappings = [
        'properties' => [
            'id' => [
                'type' => 'integer'
            ],
            'title' => [
                'type' => 'text',
            ],
            'content' => [
                'type' => 'text',
            ],
            'public_date' => [
                'type' => 'date',
                'format' => 'yyyy-MM-dd HH:mm:ss'
            ]
        ]
    ];

    public function initialize(): void
    {
        parent::initialize();
        $this->elastic = $this->getDI()->getElastic();
    }

    public function listAction()
    {
        $this->view->setVar('mappings', $this->mappings);
        $this->view->setVar('indices', $this->elastic->getIndices());
    }

    public function documentsAction()
    {
        $indexName = $this->dispatcher->getParam('indexName');

        $result = $this->elastic->search($indexName);

        $this->view->setVar('documents', $result['success'] ? $result['data'] : []);
        $this->view->setVar('searchError', $result['success'] ? '' : $result['message']);
        $this->view->setVar('indexName', $indexName);
    }

    public function infoAction()
    {
        $this->view->setVar('info', $this->elastic->info());
    }

    public function createIndexAction()
    {
        $indexName = $this->request->getPost('index_name', 'string', '');

        if (!preg_match('/^[a-z0-9_-]+$/', $indexName)) {
            $this->flash->error('Invalid index name. Only lowercase letters (a-z), numbers, hyphens and underscores are allowed.');

            return $this->response->redirect(
                $this->url->get(['for' => 'test-elastic-list'])
            );
        }

        $result = $this->elastic->createIndex($indexName, $this->mappings);

        if ($result['success']) {
            $this->flash->success('The ' . $indexName . ' index has been created.');
        } else {
            $this->flash->error('Error: ' . $result['message']);
        }

        return $this->response->redirect(
            $this->url->get([
                'for' => 'test-elastic-list'
            ])
        );
    }

    public function deleteIndexAction()
    {
        $indexName = $this->dispatcher->getParam('indexName');

        $result = $this->elastic->deleteIndex($indexName);

        if ($result['success']) {
            $this->flash->success($result['message']);
        } else {
            $this->flash->error('Error: ' . $result['message']);
        }

        return $this->response->redirect(
            $this->url->get(['for' => 'test-elastic-list'])
        );
    }

    public function indexAction()
    {
        $indexName = $this->dispatcher->getParam('indexName', null, $this->indexName);

        if ($this->request->isPost()) {
            $id = (int) $this->request->getPost('id', 'int');
            $publicDate = $this->request->getPost('public_date');

            // Convert datetime-local format (yyyy-MM-ddTHH:mm) to ES format (yyyy-MM-dd HH:mm:ss)
            if ($publicDate) {
                $publicDate = str_replace('T', ' ', $publicDate) . ':00';
            }

            $body = [
                'id' => $id,
                'title' => $this->request->getPost('title', 'string'),
                'content' => $this->request->getPost('content', 'string'),
                'public_date' => $publicDate
            ];

            $result = $this->elastic->index($indexName, $id, $body);

            if ($result['success']) {
                $this->flash->success('Document indexed successfully.');
            } else {
                $this->flash->error('Error: ' . $result['message']);
            }

            return $this->response->redirect(
                $this->url->get(['for' => 'test-elastic-documents', 'indexName' => $indexName])
            );
        }

        $this->view->setVar('indexName', $indexName);
    }

    public function disableDiskWatermarkAction()
    {
        $result = $this->elastic->disableDiskWatermark();

        if ($result['success']) {
            $this->flash->success('Disk watermark check disabled.');
        } else {
            $this->flash->error('Error: ' . $result['message']);
        }

        return $this->response->redirect(
            $this->url->get(['for' => 'test-elastic-list'])
        );
    }

    public function deleteAction()
    {
        $id = (int) $this->dispatcher->getParam('id');
        $indexName = $this->dispatcher->getParam('indexName', null, $this->indexName);

        $result = $this->elastic->delete($indexName, $id);

        if ($result['success']) {
            $this->flash->success('Document deleted successfully.');
        } else {
            $this->flash->error('Error: ' . $result['message']);
        }

        return $this->response->redirect(
            $this->url->get(['for' => 'test-elastic-documents', 'indexName' => $indexName])
        );
    }
}
