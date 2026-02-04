<?php

namespace Skeleton\Common\Models;

use Skeleton\Behaviors\Loggable;

/**
 * Class Files
 */
class Files extends ModelBase
{
    protected ?int $id = null;
    protected string $code = '';
    protected string $title = '';
    protected string $filename = '';
    protected string $dirname = '';
    protected string $extension = '';
    protected string $mimetype = '';
    protected string $filesize = '';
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

    public function getExtension(): string
    {
        return $this->extension;
    }

    public function setExtension(string $extension): void
    {
        $this->extension = $extension;
    }

    public function getMimetype(): string
    {
        return $this->mimetype;
    }

    public function setMimetype(string $mimetype): void
    {
        $this->mimetype = $mimetype;
    }

    public function getFilesize(): string
    {
        return $this->filesize;
    }

    public function setFilesize(string $filesize): void
    {
        $this->filesize = $filesize;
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
