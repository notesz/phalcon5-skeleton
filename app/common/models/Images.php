<?php

namespace Skeleton\Common\Models;

use Skeleton\Behaviors\Loggable;

/**
 * Class Images
 */
class Images extends ModelBase
{
    const TYPE_TEMP = 'tmp';
    const TYPE_TEMP_NAME = 'Temporarily file';

    protected ?int $id = null;
    protected string $type = '';
    protected ?int $parent_id = null;
    protected string $code = '';
    protected string $title = '';
    protected string $filename = '';
    protected string $dirname = '';
    protected int $order_number = 0;
    protected int $resized = 0;
    protected string $created_date = '';

    public function initialize(): void
    {
        parent::initialize();

        $this->addBehavior(new Loggable());
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function setParentId(?int $parent_id): void
    {
        $this->parent_id = $parent_id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getFilename(): string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): void
    {
        $this->filename = $filename;
    }

    public function getDirname(): string
    {
        return $this->dirname;
    }

    public function setDirname(string $dirname): void
    {
        $this->dirname = $dirname;
    }

    public function getOrderNumber(): int
    {
        return $this->order_number;
    }

    public function setOrderNumber(int $order_number): void
    {
        $this->order_number = $order_number;
    }

    public function getResized(): int
    {
        return $this->resized;
    }

    public function setResized(int $resized): void
    {
        $this->resized = $resized;
    }

    public function getCreatedDate(): string
    {
        return $this->created_date;
    }

    public function setCreatedDate(string $created_date): void
    {
        $this->created_date = $created_date;
    }
}
