<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class ConjuredFeatureTest extends TestCase
{
    protected function setUp(): void
    {
        $this->markTestSkipped('Conjured behavior is introduced in Phase 5.');
    }

    public function testConjuredItemLosesTwoQualityPerDay(): void
    {
        $item = new Item('Conjured Mana Cake', 10, 20);
        (new GildedRose([$item]))->updateQuality();

        $this->assertSame(9, $item->sellIn);
        $this->assertSame(18, $item->quality);
    }

    public function testConjuredItemLosesFourQualityOncePastSellByDate(): void
    {
        $item = new Item('Conjured Mana Cake', 0, 20);
        (new GildedRose([$item]))->updateQuality();

        $this->assertSame(-1, $item->sellIn);
        $this->assertSame(16, $item->quality);
    }

    public function testConjuredItemQualityNeverNegative(): void
    {
        $item = new Item('Conjured Mana Cake', 5, 1);
        (new GildedRose([$item]))->updateQuality();

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(0, $item->quality);
    }

    public function testAnyItemWhoseNameStartsWithConjuredIsConjured(): void
    {
        $item = new Item('Conjured Elixir of the Mongoose', 5, 10);
        (new GildedRose([$item]))->updateQuality();

        $this->assertSame(4, $item->sellIn);
        $this->assertSame(8, $item->quality);
    }
}
