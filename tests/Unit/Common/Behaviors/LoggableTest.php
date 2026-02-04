<?php

declare(strict_types=1);

namespace Tests\Unit\Common\Behaviors;

use Tests\_support\PhalconTestCase;
use Skeleton\Behaviors\Loggable;
use Phalcon\Mvc\Model;
use Phalcon\Config\Config;

class LoggableTest extends PhalconTestCase
{
    public function testNotifyReturnsEarlyWhenLoggingDisabled(): void
    {
        $this->di->setShared('config', function () {
            return new Config(['database_log' => ['enable' => false]]);
        });

        $model = $this->createMock(Model::class);
        $model->expects($this->never())->method('toArray');

        $loggable = new Loggable();
        $loggable->notify('afterCreate', $model);
    }

    public function testNotifyIgnoresUnknownEventTypes(): void
    {
        $this->di->setShared('config', function () {
            return new Config(['database_log' => ['enable' => true]]);
        });

        $mockLog = $this->createMock(\Phalcon\Logger\Logger::class);
        $mockLog->expects($this->never())->method('info');
        $this->di->setShared('log', $mockLog);

        $model = $this->createMock(Model::class);

        $loggable = new Loggable();
        $loggable->notify('beforeCreate', $model);
    }

    public function testMissingMethodDoesNothing(): void
    {
        $model = $this->createMock(Model::class);

        $loggable = new Loggable();
        $loggable->missingMethod($model, 'someMethod');

        $this->assertTrue(true);
    }

    public function testNotifyAfterCreateLogsInsert(): void
    {
        $this->di->setShared('config', function () {
            return new Config(['database_log' => ['enable' => true]]);
        });

        $mockLog = $this->createMock(\Phalcon\Logger\Logger::class);
        $mockLog->expects($this->once())
            ->method('info')
            ->with($this->callback(function (string $message): bool {
                $data = json_decode($message, true);
                return $data['operation'] === 'INSERT'
                    && isset($data['model_data']['id'])
                    && $data['model_data']['id'] === 42;
            }));
        $this->di->setShared('log', $mockLog);

        $model = $this->createMock(Model::class);
        $model->method('toArray')->willReturn(['id' => 42, 'name' => 'test']);

        $loggable = new Loggable();
        $loggable->notify('afterCreate', $model);
    }

    public function testNotifyAfterDeleteLogsDelete(): void
    {
        $this->di->setShared('config', function () {
            return new Config(['database_log' => ['enable' => true]]);
        });

        $mockLog = $this->createMock(\Phalcon\Logger\Logger::class);
        $mockLog->expects($this->once())
            ->method('info')
            ->with($this->callback(function (string $message): bool {
                $data = json_decode($message, true);
                return $data['operation'] === 'DELETE';
            }));
        $this->di->setShared('log', $mockLog);

        $model = $this->createMock(Model::class);
        $model->id = 1;
        $model->method('toArray')->willReturn(['id' => 1]);

        $loggable = new Loggable();
        $loggable->notify('afterDelete', $model);
    }

    public function testNotifyAfterUpdateLogsDiff(): void
    {
        $this->di->setShared('config', function () {
            return new Config(['database_log' => ['enable' => true]]);
        });

        $mockLog = $this->createMock(\Phalcon\Logger\Logger::class);
        $mockLog->expects($this->once())
            ->method('info')
            ->with($this->callback(function (string $message): bool {
                $data = json_decode($message, true);
                return $data['operation'] === 'UPDATE'
                    && isset($data['diff']['name'])
                    && $data['diff']['name']['from'] === 'old'
                    && $data['diff']['name']['to'] === 'new';
            }));
        $this->di->setShared('log', $mockLog);

        $model = $this->createMock(Model::class);
        $model->id = 1;
        $model->method('getOldSnapshotData')->willReturn(['name' => 'old']);
        $model->method('toArray')->willReturn(['name' => 'new']);
        $model->method('getUpdatedFields')->willReturn(['name']);

        $loggable = new Loggable();
        $loggable->notify('afterUpdate', $model);
    }
}
