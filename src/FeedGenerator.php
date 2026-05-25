<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator;

use Saeed\FeedGenerator\Feed\FeedItem;
use Saeed\FeedGenerator\Writer\WriterInterface;

/**
 * Collects feed items and renders them through any WriterInterface.
 *
 * Example:
 *   $gen = new FeedGenerator(new GoogleXmlWriter('My Store', 'https://store.test'));
 *   $gen->add($item);
 *   echo $gen->generate();
 */
final class FeedGenerator
{
    /** @var FeedItem[] */
    private array $items = [];

    public function __construct(
        private WriterInterface $writer,
    ) {
    }

    public function add(FeedItem $item): self
    {
        $this->items[] = $item;

        return $this;
    }

    /**
     * @param iterable<FeedItem> $items
     */
    public function addMany(iterable $items): self
    {
        foreach ($items as $item) {
            $this->add($item);
        }

        return $this;
    }

    public function using(WriterInterface $writer): self
    {
        $this->writer = $writer;

        return $this;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function generate(): string
    {
        return $this->writer->write($this->items);
    }

    /**
     * Stream the feed directly to a file (memory-friendly for large catalogs
     * when combined with a generator-based source).
     */
    public function save(string $path): int
    {
        $bytes = file_put_contents($path, $this->generate());
        if ($bytes === false) {
            throw new \RuntimeException("Could not write feed to {$path}");
        }

        return $bytes;
    }
}
