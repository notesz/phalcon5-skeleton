<?php

declare(strict_types=1);

namespace Tests\_support;

use PHPUnit\Framework\TestCase as PHPUnitTestCase;

/**
 * Base test case for tests that do NOT need Phalcon DI.
 */
abstract class TestCase extends PHPUnitTestCase
{
}
