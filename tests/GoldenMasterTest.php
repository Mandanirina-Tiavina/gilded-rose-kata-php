<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
        'Conjured Mana Cake',
    ];

    private const DAYS = 3;

    private const SELL_IN_MIN = -2;

    private const SELL_IN_MAX = 15;

    private const QUALITY_MIN = 0;

    private const QUALITY_MAX = 50;

    private const SULFURAS_QUALITY = 80;

    public function testBehaviorMatchesTheGoldenMaster(): void
    {
        $actual = $this->simulate();
        $path = __DIR__ . '/fixtures/golden-master.txt';

        if (getenv('GOLDEN_MASTER_UPDATE') === '1') {
            file_put_contents($path, $actual);
        }

        $expected = (string) file_get_contents($path);
        $expected = str_replace("\r\n", "\n", $expected);

        $this->assertSame($expected, $actual);
    }

    private function simulate(): string
    {
        $output = '';

        foreach (self::NAMES as $name) {
            for ($sellIn = self::SELL_IN_MIN; $sellIn <= self::SELL_IN_MAX; $sellIn++) {
                for ($quality = self::QUALITY_MIN; $quality <= self::QUALITY_MAX; $quality++) {
                    $output .= $this->simulateOne($name, $sellIn, $quality);
                }
            }
        }

        for ($sellIn = self::SELL_IN_MIN; $sellIn <= self::SELL_IN_MAX; $sellIn++) {
            $output .= $this->simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, self::SULFURAS_QUALITY);
        }

        return $output;
    }

    private function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);
        $line = "{$name}, {$sellIn}, {$quality}";

        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $line .= " -> {$item->sellIn},{$item->quality}";
        }

        return $line . "\n";
    }
}
