<?php

declare(strict_types=1);

namespace Tests\Unit\Library;

use Tests\_support\PhalconTestCase;
use Skeleton\Library\Xls;

class XlsTest extends PhalconTestCase
{
    public function testDefaultTitleConstant(): void
    {
        $this->assertSame('Document', Xls::DEFAULT_TITLE);
    }

    public function testAddRowAppendsSingleRow(): void
    {
        $xls = new Xls();
        $result = $xls->addRow(['A', 'B', 'C']);

        $this->assertCount(1, $result);
        $this->assertSame(['A', 'B', 'C'], $result[0]);
    }

    public function testAddRowAppendsMultipleRows(): void
    {
        $xls = new Xls();
        $xls->addRow(['row1']);
        $xls->addRow(['row2']);
        $result = $xls->addRow(['row3']);

        $this->assertCount(3, $result);
    }

    public function testAddRowReturnsAllRows(): void
    {
        $xls = new Xls();
        $xls->addRow(['a', 'b']);
        $result = $xls->addRow(['c', 'd']);

        $this->assertSame([['a', 'b'], ['c', 'd']], $result);
    }

    public function testSetTitleDoesNotThrow(): void
    {
        $xls = new Xls();
        $xls->setTitle('My Report');
        $this->assertTrue(true);
    }

    public function testGetAlphasGeneratesCorrectCount(): void
    {
        $xls = new Xls();

        $reflection = new \ReflectionMethod($xls, 'getAlphas');
        $alphas = $reflection->invoke($xls);

        // 26 single letters + 26*26 double letters = 702
        $this->assertCount(702, $alphas);
    }

    public function testGetAlphasStartsWithA(): void
    {
        $xls = new Xls();

        $reflection = new \ReflectionMethod($xls, 'getAlphas');
        $alphas = $reflection->invoke($xls);

        $this->assertSame('A', $alphas[0]);
    }

    public function testGetAlphasEndsWithZZ(): void
    {
        $xls = new Xls();

        $reflection = new \ReflectionMethod($xls, 'getAlphas');
        $alphas = $reflection->invoke($xls);

        $this->assertSame('Z', $alphas[25]);
        $this->assertSame('AA', $alphas[26]);
        $this->assertSame('ZZ', $alphas[701]);
    }
}
