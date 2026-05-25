<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Tests;

use PHPUnit\Framework\TestCase;
use Saeed\FeedGenerator\Exception\InvalidProductException;
use Saeed\FeedGenerator\Feed\FeedItem;

final class FeedItemTest extends TestCase
{
    public function testFormatsPriceWithCurrency(): void
    {
        $item = $this->makeItem(price: 19.5);
        $this->assertSame('19.50 USD', $item->formattedPrice());
    }

    public function testToArrayMergesExtraAttributes(): void
    {
        $item = $this->makeItem(extra: ['brand' => 'Acme', 'gtin' => '0123456789012']);
        $data = $item->toArray();

        $this->assertSame('Acme', $data['brand']);
        $this->assertSame('0123456789012', $data['gtin']);
        $this->assertSame('in stock', $data['availability']);
    }

    public function testRejectsEmptyId(): void
    {
        $this->expectException(InvalidProductException::class);
        $this->makeItem(id: '');
    }

    public function testRejectsNegativePrice(): void
    {
        $this->expectException(InvalidProductException::class);
        $this->makeItem(price: -5.0);
    }

    public function testRejectsInvalidAvailability(): void
    {
        $this->expectException(InvalidProductException::class);
        new FeedItem('1', 'T', 'D', 'l', 'i', 1.0, 'USD', 'maybe');
    }

    private function makeItem(
        string $id = 'SKU1',
        string $title = 'Demo',
        float $price = 10.0,
        array $extra = [],
    ): FeedItem {
        return new FeedItem(
            id: $id,
            title: $title,
            description: 'A demo product',
            link: 'https://store.test/p/1',
            imageLink: 'https://store.test/img/1.jpg',
            price: $price,
            extra: $extra,
        );
    }
}
