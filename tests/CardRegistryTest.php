<?php

namespace BradTipper\DashboardFramework\Tests;

use BradTipper\DashboardFramework\CardRegistry;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class CardRegistryTest extends TestCase
{
    public function testShorthandAndFullEntries(): void
    {
        $definitions = CardRegistry::definitions([
            'short' => 'App\\ShortCard',
            'full' => ['class' => 'App\\FullCard', 'sort' => 5, 'width' => 2],
        ]);

        $this->assertSame(['full', 'short'], array_column($definitions, 'key'));
        $this->assertSame(2, $definitions[0]['width']);
        $this->assertNull($definitions[1]['width']);
    }

    public function testSortsAndKeepsConfigOrderForTies(): void
    {
        $definitions = CardRegistry::definitions([
            'unsortedA' => 'A',
            'second' => ['class' => 'B', 'sort' => 20],
            'unsortedB' => 'C',
            'first' => ['class' => 'D', 'sort' => 10],
        ]);

        $this->assertSame(['first', 'second', 'unsortedA', 'unsortedB'], array_column($definitions, 'key'));
    }

    public function testFalseOrNullRemovesACard(): void
    {
        $this->assertSame([], CardRegistry::definitions(['off' => false, 'gone' => null]));
    }

    public function testEntryWithoutAClassFails(): void
    {
        $this->expectException(InvalidArgumentException::class);
        CardRegistry::definitions(['broken' => ['sort' => 1]]);
    }
}
