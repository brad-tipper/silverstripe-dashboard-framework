<?php

namespace BradTipper\DashboardFramework\Tests;

use BradTipper\DashboardFramework\Format;
use PHPUnit\Framework\TestCase;

class FormatTest extends TestCase
{
    public function testValues(): void
    {
        $this->assertSame('0', Format::value(0));
        $this->assertSame('12,345', Format::value(12345));
        $this->assertSame('1,234.50', Format::value(1234.5));
        $this->assertSame('$10', Format::value('$10'));
        $this->assertSame('—', Format::value(null));
        $this->assertSame('—', Format::value(''));
    }
}
