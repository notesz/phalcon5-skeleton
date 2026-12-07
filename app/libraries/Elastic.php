<?php

namespace Skeleton\Library;

use \Elastic\Elasticsearch\Client as ElasticClient;
use \Elastic\Elasticsearch\ClientBuilder as ElasticClientBuilder;

/**
 * Elastic library.
 */
class Elastic
{
    protected \Phalcon\Config\Config $config;
    protected ElasticClient $client;

    public function __construct()
    {
        $this->config = \Phalcon\Di\Di::getDefault()->get('config');

        $this->client = ElasticClientBuilder::create()
            ->setHosts([
                $this->config->elastic->host . ':' . $this->config->elastic->port
            ])
            ->setBasicAuthentication(
                $this->config->elastic->username,
                $this->config->elastic->password
            )
            ->build();
    }

    public function info(): array
    {
        try {
            $info = $this->client->info();

            return [
                'success' => true,
                'status'  => $info->getStatusCode(),
                'reason'  => $info->getReasonPhrase(),
                'headers' => $info->getHeaders(),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function disableDiskWatermark() : array
    {
        try {
            $response = $this->client->cluster()->putSettings([
                'body' => [
                    'transient' => [
                        'cluster.routing.allocation.disk.threshold_enabled' => false
                    ]
                ]
            ]);

            return [
                'success' => true,
                'data' => $response->asArray()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function createIndex(string $index, array $mappings = []) : array
    {
        try {
            $params['index'] = $index;
            $params['body']['settings'] = ['number_of_replicas' => 0];
            $params['body']['mappings'] = $mappings;

            $response = $this->client->indices()->create($params);

            return [
                'success' => true,
                'data' => $response->asArray()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function deleteIndex(string $index) : array
    {
        try {
            $this->client->indices()->delete(['index' => $index]);

            return [
                'success' => true,
                'message' => 'Index "' . $index . '" deleted.'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function getIndices() : array
    {
        try {
            $response = $this->client->cat()->indices([
                'format' => 'json'
            ]);

            return $response->asArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function index(string $index, int $id, array $body = []) : array
    {
        try {
            $this->client->index([
                'index' => $index,
                'id' => $id,
                'refresh' => true,
                'body' => $body
            ]);

            return [
                'success' => true,
                'message' => 'Document indexed.'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function delete(string $index, int $id) : array
    {
        try {
            $this->client->delete([
                'index' => $index,
                'id' => $id,
                'refresh' => true,
            ]);

            return [
                'success' => true,
                'message' => 'Document deleted.'
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function search(string $index, array $query = []) : array
    {
        try {
            $body = empty($query)
                ? ['query' => ['match_all' => (object)[]]]
                : $query;

            $response = $this->client->search([
                'index' => $index,
                'body'  => $body
            ]);

            return [
                'success' => true,
                'data'    => $response->asArray()['hits']['hits'],
                'message' => ''
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data'    => [],
                'message' => $e->getMessage()
            ];
        }
    }
}
