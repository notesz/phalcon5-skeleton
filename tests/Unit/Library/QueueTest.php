<?php

declare(strict_types=1);

namespace Tests\Unit\Library;

use Tests\_support\PhalconTestCase;
use Skeleton\Library\Queue;
use Skeleton\Common\Models\Queue as ModelsQueue;

class QueueTest extends PhalconTestCase
{
    public function testMaxErrorCountConstant(): void
    {
        $this->assertSame(5, Queue::MAX_ERROR_COUNT);
    }

    public function testModelStatusConstants(): void
    {
        $this->assertSame('new', ModelsQueue::STATUS_NEW);
        $this->assertSame('pending', ModelsQueue::STATUS_PENDING);
        $this->assertSame('success', ModelsQueue::STATUS_SUCCESS);
        $this->assertSame('error', ModelsQueue::STATUS_ERROR);
        $this->assertSame('die', ModelsQueue::STATUS_DIE);
    }

    public function testConstructorSetsConfig(): void
    {
        $queue = new Queue();

        $reflection = new \ReflectionProperty($queue, 'config');
        $this->assertNotNull($reflection->getValue($queue));
    }

    public function testModelGettersSetters(): void
    {
        $model = new ModelsQueue();

        $model->setTask('send_email');
        $this->assertSame('send_email', $model->getTask());

        $model->setData('{"key":"value"}');
        $this->assertSame('{"key":"value"}', $model->getData());

        $model->setStatus(ModelsQueue::STATUS_NEW);
        $this->assertSame('new', $model->getStatus());

        $model->setCounter(3);
        $this->assertSame(3, $model->getCounter());

        $model->setErrorMessage('some error');
        $this->assertSame('some error', $model->getErrorMessage());

        $model->setCreatedDatetime('2026-01-01 00:00:00');
        $this->assertSame('2026-01-01 00:00:00', $model->getCreatedDatetime());

        $model->setTimingDatetime('2026-01-01 01:00:00');
        $this->assertSame('2026-01-01 01:00:00', $model->getTimingDatetime());

        $model->setRunDatetime('2026-01-01 02:00:00');
        $this->assertSame('2026-01-01 02:00:00', $model->getRunDatetime());
    }

    public function testModelIdDefaultsToNull(): void
    {
        $model = new ModelsQueue();
        $this->assertNull($model->getId());
    }
}
