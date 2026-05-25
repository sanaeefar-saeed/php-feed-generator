<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Feed;

use Saeed\FeedGenerator\Exception\InvalidProductException;

/**
 * An immutable representation of a single product in a shopping feed.
 *
 * Maps to the common subset of the Google Shopping and Meta product specs.
 */
final class FeedItem
{
    public const IN_STOCK = 'in stock';
    public const OUT_OF_STOCK = 'out of stock';
    public const PREORDER = 'preorder';

    /**
     * @param array<string, string> $extra Additional optional attributes
     *                                      (brand, gtin, mpn, google_product_category, ...)
     */
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly string $description,
        public readonly string $link,
        public readonly string $imageLink,
        public readonly float $price,
        public readonly string $currency = 'USD',
        public readonly string $availability = self::IN_STOCK,
        public readonly array $extra = [],
    ) {
        if ($this->id === '') {
            throw new InvalidProductException('Feed item id cannot be empty.');
        }
        if ($this->title === '') {
            throw new InvalidProductException("Feed item {$this->id} requires a title.");
        }
        if ($this->price < 0) {
            throw new InvalidProductException("Feed item {$this->id} has a negative price.");
        }
        if (!in_array($this->availability, [self::IN_STOCK, self::OUT_OF_STOCK, self::PREORDER], true)) {
            throw new InvalidProductException("Feed item {$this->id} has an invalid availability value.");
        }
    }

    public function formattedPrice(): string
    {
        return number_format($this->price, 2, '.', '') . ' ' . $this->currency;
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        return array_merge([
            'id'           => $this->id,
            'title'        => $this->title,
            'description'  => $this->description,
            'link'         => $this->link,
            'image_link'   => $this->imageLink,
            'price'        => $this->formattedPrice(),
            'availability' => $this->availability,
        ], $this->extra);
    }
}
