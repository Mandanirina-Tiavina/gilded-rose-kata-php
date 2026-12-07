<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

final class BackstagePassUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        --$item->sellIn;

        if ($item->sellIn < 0) {
            $item->quality = self::MIN_QUALITY;
            return;
        }

        $increase = 1;

        if ($item->sellIn < 10) {
            ++$increase;
        }

        if ($item->sellIn < 5) {
            ++$increase;
        }

        $item->quality = min(self::MAX_QUALITY, $item->quality + $increase);
    }
}
