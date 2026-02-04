<?php

namespace Skeleton\Behaviors;

use Phalcon\Mvc\Model\BehaviorInterface;
use Phalcon\Mvc\ModelInterface;
use Phalcon\Di\Di;

class Loggable implements BehaviorInterface
{
    protected ModelInterface $model;

    public function missingMethod(ModelInterface $model, string $method, array $arguments = []): void
    {
    }

    public function notify(string $eventType, ModelInterface $model): void
    {
        if (Di::getDefault()->get('config')->database_log->enable !== true) {
            return;
        }

        $this->model = $model;

        match ($eventType) {
            'afterCreate' => $this->log(['operation' => 'INSERT']),
            'afterDelete' => $this->log(['operation' => 'DELETE']),
            'afterUpdate' => $this->logUpdate(),
            default => null,
        };
    }

    protected function logUpdate(): void
    {
        $from = $this->model->getOldSnapshotData();
        $to = $this->model->toArray();
        $diff = $this->model->getUpdatedFields();

        $updatedData = [];

        foreach ($diff as $key) {
            $updatedData[$key] = [
                'from' => $from[$key] ?? null,
                'to' => $to[$key] ?? null
            ];
        }

        $this->log([
            'operation' => 'UPDATE',
            'diff' => $updatedData
        ]);
    }

    protected function log(array $messageData): void
    {
        $messageData['model'] = get_class($this->model);
        $messageData['model_id'] = $this->model->id;
        $messageData['model_data'] = $this->model->toArray();

        Di::getDefault()->get('log')->info(
            json_encode($messageData, JSON_UNESCAPED_UNICODE)
        );
    }
}
