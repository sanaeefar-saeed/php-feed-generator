<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Writer;

use Saeed\FeedGenerator\Feed\FeedItem;

/**
 * Strategy for serializing a collection of feed items into a concrete format.
 */
interface WriterInterface
{
    /**
     * @param iterable<FeedItem> $items
     */
    public function write(iterable $items): string;

    public function contentType(): string;
}
