<?php

namespace Skeleton\Common\Models;

/**
 * Contents model.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class ModelBase extends \Phalcon\Mvc\Model
{
    public function initialize(): void
    {
        $this->setWriteConnectionService("database");
        $this->setReadConnectionService("database_slave");
    }
}
