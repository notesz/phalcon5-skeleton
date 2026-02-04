<?php

namespace Skeleton\Common\Models;

/**
 * Class Queue
 */
class Queue extends ModelBase
{
    const STATUS_NEW     = 'new';
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_ERROR   = 'error';
    const STATUS_DIE     = 'die';

    protected ?int $id = null;
    protected string $task = '';
    protected ?string $data = null;
    protected string $created_datetime = '';
    protected string $timing_datetime = '';
    protected ?string $run_datetime = null;
    protected string $status = '';
    protected int $counter = 0;
    protected string $error_message = '';

    public function initialize(): void
    {
        parent::initialize();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getTask(): string
    {
        return $this->task;
    }

    public function setTask(string $task): void
    {
        $this->task = $task;
    }

    public function getData(): ?string
    {
        return $this->data;
    }

    public function setData(string $data): void
    {
        $this->data = $data;
    }

    public function getCreatedDatetime(): string
    {
        return $this->created_datetime;
    }

    public function setCreatedDatetime(string $created_datetime): void
    {
        $this->created_datetime = $created_datetime;
    }

    public function getTimingDatetime(): string
    {
        return $this->timing_datetime;
    }

    public function setTimingDatetime(string $timing_datetime): void
    {
        $this->timing_datetime = $timing_datetime;
    }

    public function getRunDatetime(): ?string
    {
        return $this->run_datetime;
    }

    public function setRunDatetime(string $run_datetime): void
    {
        $this->run_datetime = $run_datetime;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getCounter(): int
    {
        return $this->counter;
    }

    public function setCounter(int $counter): void
    {
        $this->counter = $counter;
    }

    public function getErrorMessage(): string
    {
        return $this->error_message;
    }

    public function setErrorMessage(string $error_message): void
    {
        $this->error_message = $error_message;
    }
}
