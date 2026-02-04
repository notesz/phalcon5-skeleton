<?php

declare(strict_types=1);

namespace Skeleton\Modules\Cli\Tasks;

/**
 * Main task.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class MainTask extends \Phalcon\Cli\Task
{
    public function mainAction(): void
    {
        (new HelpTask())->mainAction();
    }
}
