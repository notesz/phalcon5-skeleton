<?php

declare(strict_types=1);

namespace Tests\Unit\Common\Traits;

use Tests\_support\TestCase;
use Skeleton\Traits\HttpBehavior;
use Phalcon\Http\Response;

class HttpBehaviorTest extends TestCase
{
    private object $instance;

    protected function setUp(): void
    {
        parent::setUp();

        $this->instance = new class {
            use HttpBehavior;
        };
    }

    public function testJsonResponseReturnsResponseObject(): void
    {
        $response = $this->instance->jsonResponse(['key' => 'value']);
        $this->assertInstanceOf(Response::class, $response);
    }

    public function testJsonResponseSetsCorrectContentType(): void
    {
        $response = $this->instance->jsonResponse(['test']);
        $headers = $response->getHeaders();
        $this->assertSame('application/json; charset=UTF-8', $headers->get('Content-Type'));
    }

    public function testJsonResponseSetsCorrectContent(): void
    {
        $data = ['name' => 'test', 'count' => 42];
        $response = $this->instance->jsonResponse($data);
        $this->assertSame(json_encode($data), $response->getContent());
    }

    public function testJsonResponseDefaultStatusCode(): void
    {
        $response = $this->instance->jsonResponse([]);
        $this->assertSame(200, $response->getStatusCode());
    }

    public function testJsonResponseCustomStatusCode(): void
    {
        $response = $this->instance->jsonResponse(
            ['error' => 'not found'],
            404,
            'Not Found'
        );
        $this->assertSame(404, $response->getStatusCode());
    }

    public function testJsonResponseHandlesNullContent(): void
    {
        $response = $this->instance->jsonResponse(null);
        $this->assertSame('null', $response->getContent());
    }

    public function testJsonResponseHandlesStringContent(): void
    {
        $response = $this->instance->jsonResponse('plain string');
        $this->assertSame('"plain string"', $response->getContent());
    }

    public function testJsonResponseHandlesEmptyArray(): void
    {
        $response = $this->instance->jsonResponse([]);
        $this->assertSame('[]', $response->getContent());
    }

    public function testJsonResponseHandlesNestedArray(): void
    {
        $data = ['a' => ['b' => ['c' => 1]]];
        $response = $this->instance->jsonResponse($data);
        $this->assertSame('{"a":{"b":{"c":1}}}', $response->getContent());
    }
}
