<?php

namespace Skeleton\Modules\Test\Controllers;

/**
 * Xdebug controller.
 *
 * @copyright Copyright (c) 2026 innobotics (https://innobotics.eu)
 * @author Norbert Lakatos <norbert@innobotics.eu>
 */
class XdebugController extends \Skeleton\Modules\Test\Controllers\ControllerBase
{
    public function initialize(): void
    {
        parent::initialize();
    }

    public function xdebugAction()
    {
        // 1) Scalar variables — inspect these in the Variables panel
        $string = 'Hello Xdebug';
        $number = 42;
        $pi = 3.14159;
        $flag = true;

        // 2) Array — expand in Variables panel to see keys/values
        $users = [
            ['id' => 1, 'name' => 'Alice', 'role' => 'admin'],
            ['id' => 2, 'name' => 'Bob',   'role' => 'editor'],
            ['id' => 3, 'name' => 'Carol', 'role' => 'viewer'],
        ];

        // 3) Loop — step through iterations with F8 (Step Over)
        $roles = [];
        foreach ($users as $user) {
            $roles[$user['name']] = strtoupper($user['role']);
        }

        // 4) Function call — use F7 (Step Into) to enter this method
        $factorial = $this->calculateFactorial(6);

        // 5) Recursive call stack — set a breakpoint inside calculateFactorial()
        //    and watch the Call Stack panel grow with each recursive call

        // 6) Object inspection
        $config = $this->getDI()->getConfig();
        $project = $config->project;

        // 7) Conditional state — set a conditional breakpoint here:
        //    right-click breakpoint → Condition: $i === 3
        $squares = [];
        for ($i = 0; $i < 5; $i++) {
            $squares[] = $i * $i;
        }

        // 8) Exception — step into this to see the catch block
        $errorMessage = $this->triggerException();

        // Pass results to view
        $this->view->setVars([
            'string'       => $string,
            'number'       => $number,
            'pi'           => $pi,
            'flag'         => $flag,
            'users'        => $users,
            'roles'        => $roles,
            'factorial'    => $factorial,
            'project'      => $project,
            'squares'      => $squares,
            'errorMessage' => $errorMessage,
        ]);
    }

    /**
     * Recursive factorial — useful for exploring the Call Stack panel.
     */
    private function calculateFactorial(int $n): int
    {
        if ($n <= 1) {
            return 1; // Set a breakpoint here to see the deepest call
        }

        return $n * $this->calculateFactorial($n - 1);
    }

    /**
     * Triggers a caught exception — useful for testing exception breakpoints.
     */
    private function triggerException(): string
    {
        try {
            throw new \RuntimeException('This is a test exception for Xdebug');
        } catch (\RuntimeException $e) {
            return $e->getMessage(); // Inspect $e in the Variables panel
        }
    }
}
