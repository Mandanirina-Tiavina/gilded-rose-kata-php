<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    public function testNormalItemLosesOneQualityAndOneSellInPerDay(): void
    {
        $item = $this->updateOnce('+5 Dexterity Vest', 10, 20);

        $this->assertItemState($item, 9, 19);
    }

    public function testNormalItemLosesTwoQualityOncePastSellByDate(): void
    {
        $item = $this->updateOnce('+5 Dexterity Vest', 0, 20);

        $this->assertItemState($item, -1, 18);
    }

    public function testNormalItemKeepsDegradingTwiceAsFastWhenAlreadyExpired(): void
    {
        $item = $this->updateOnce('+5 Dexterity Vest', -5, 20);

        $this->assertItemState($item, -6, 18);
    }

    public function testNormalItemQualityIsNeverNegative(): void
    {
        $item = $this->updateOnce('+5 Dexterity Vest', 5, 0);

        $this->assertItemState($item, 4, 0);
    }

    public function testExpiredNormalItemQualityIsNeverNegative(): void
    {
        $this->assertItemState($this->updateOnce('+5 Dexterity Vest', 0, 1), -1, 0);
        $this->assertItemState($this->updateOnce('+5 Dexterity Vest', -1, 0), -2, 0);
    }

    public function testUnknownItemDegradesLikeANormalItem(): void
    {
        $item = $this->updateOnce('Unknown Item', 10, 20);

        $this->assertItemState($item, 9, 19);
    }

    public function testAgedBrieGainsOneQualityPerDay(): void
    {
        $item = $this->updateOnce('Aged Brie', 5, 10);

        $this->assertItemState($item, 4, 11);
    }

    public function testAgedBrieGainsTwoQualityOncePastSellByDate(): void
    {
        $item = $this->updateOnce('Aged Brie', 0, 10);

        $this->assertItemState($item, -1, 12);
    }

    public function testAgedBrieQualityNeverExceedsFifty(): void
    {
        $item = $this->updateOnce('Aged Brie', 5, 50);

        $this->assertItemState($item, 4, 50);
    }

    public function testExpiredAgedBrieQualityNeverExceedsFifty(): void
    {
        $this->assertItemState($this->updateOnce('Aged Brie', 0, 49), -1, 50);
        $this->assertItemState($this->updateOnce('Aged Brie', -1, 50), -2, 50);
    }

    public function testSulfurasNeverChanges(): void
    {
        $item = $this->updateOnce('Sulfuras, Hand of Ragnaros', 0, 80);

        $this->assertItemState($item, 0, 80);
    }

    public function testSulfurasNeverChangesEvenWithNegativeSellIn(): void
    {
        $item = $this->updateOnce('Sulfuras, Hand of Ragnaros', -1, 80);

        $this->assertItemState($item, -1, 80);
    }

    public function testBackstagePassGainsOneQualityWhenMoreThanTenDaysLeft(): void
    {
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            14,
            21
        );
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 11, 20),
            10,
            21
        );
    }

    public function testBackstagePassGainsTwoQualityWhenTenDaysOrLess(): void
    {
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 10, 20),
            9,
            22
        );
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 6, 20),
            5,
            22
        );
    }

    public function testBackstagePassGainsThreeQualityWhenFiveDaysOrLess(): void
    {
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 5, 20),
            4,
            23
        );
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 1, 20),
            0,
            23
        );
    }

    public function testBackstagePassDropsToZeroAfterTheConcert(): void
    {
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 0, 20),
            -1,
            0
        );
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', -1, 20),
            -2,
            0
        );
    }

    public function testBackstagePassQualityNeverExceedsFifty(): void
    {
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 15, 50),
            14,
            50
        );
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            9,
            50
        );
        $this->assertItemState(
            $this->updateOnce('Backstage passes to a TAFKAL80ETC concert', 5, 48),
            4,
            50
        );
    }

    public function testConjuredItemCurrentlyDegradesLikeANormalItem(): void
    {
        $this->assertItemState($this->updateOnce('Conjured Mana Cake', 10, 20), 9, 19);
        $this->assertItemState($this->updateOnce('Conjured Mana Cake', 0, 20), -1, 18);
    }

    public function testEachItemOfTheInventoryIsUpdatedIndependently(): void
    {
        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
        ];

        (new GildedRose($items))->updateQuality();

        $this->assertItemState($items[0], 9, 19);
        $this->assertItemState($items[1], 1, 1);
        $this->assertItemState($items[2], 0, 80);
    }

    public function testNormalItemDegradesOverSeveralDaysAcrossTheSellByDate(): void
    {
        $item = new Item('+5 Dexterity Vest', 2, 10);
        $app = new GildedRose([$item]);

        $app->updateQuality();
        $app->updateQuality();
        $this->assertItemState($item, 0, 8);

        $app->updateQuality();
        $this->assertItemState($item, -1, 6);
    }

    public function testEmptyInventoryIsSupported(): void
    {
        $items = [];

        (new GildedRose($items))->updateQuality();

        $this->assertSame([], $items);
    }

    private function updateOnce(string $name, int $sellIn, int $quality): Item
    {
        $item = new Item($name, $sellIn, $quality);
        (new GildedRose([$item]))->updateQuality();

        return $item;
    }

    private function assertItemState(Item $item, int $expectedSellIn, int $expectedQuality): void
    {
        $this->assertSame($expectedSellIn, $item->sellIn);
        $this->assertSame($expectedQuality, $item->quality);
    }
}
