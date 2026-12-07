<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterResolver;

final class GildedRose
{
    private ItemUpdaterResolver $updaterResolver;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
        $this->updaterResolver = new ItemUpdaterResolver();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterResolver->resolve($item)->update($item);
        }
    }
}
