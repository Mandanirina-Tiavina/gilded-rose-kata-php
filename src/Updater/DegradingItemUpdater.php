<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class DegradingItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;

    public function __construct(
        private int $dailyRate = 1
    ) {
    }

    public function update(Item $item): void
    {
        --$item->sellIn;

        $rate = $item->sellIn < 0 ? $this->dailyRate * 2 : $this->dailyRate;
        $item->quality = max(self::MIN_QUALITY, $item->quality - $rate);
    }
}
