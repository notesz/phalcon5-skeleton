<?php

namespace Skeleton\Modules\Test\Controllers;

/**
 * PHPinfo controller.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class PhpinfoController extends \Skeleton\Modules\Test\Controllers\ControllerBase
{
    public function initialize(): void
    {
        parent::initialize();
    }

    public function phpinfoAction()
    {
        if ($this->getDI()->getConfig()->environment !== 'dev') {
            return $this->forward404();
        }
    }
}
