# PHP Feed Generator

A small, framework-agnostic PHP library that turns your products into
**Google Shopping** (RSS/XML) and **Meta / Facebook** (CSV) product feeds.
Drop it into a Magento, Laravel, or plain-PHP project.

> Author: **Saeed Sanaeefar** — Senior Magento & Headless Commerce Engineer

## What it demonstrates

- **Clean library design**: an immutable `FeedItem` value object, a `WriterInterface`
  strategy, and a `FeedGenerator` facade — easy to extend with new formats.
- **Strict, validated input**: the value object rejects bad data early with a
  domain exception, so you never ship a malformed feed.
- **Correct XML**: namespaced `g:` elements, proper escaping, well-formed output
  (verified in tests).
- **PHP 8.1+**: readonly promoted properties, named arguments, enums-style consts.
- **Tested** (PHPUnit) and **CI** across PHP 8.1 / 8.2 / 8.3.

## Install

```bash
composer require saeed/feed-generator
```

## Usage

### Google Shopping (XML)

```php
use Saeed\FeedGenerator\Feed\FeedItem;
use Saeed\FeedGenerator\FeedGenerator;
use Saeed\FeedGenerator\Writer\GoogleXmlWriter;

$generator = new FeedGenerator(
    new GoogleXmlWriter('My Store', 'https://store.test', 'Daily product feed')
);

$generator->add(new FeedItem(
    id:          'SKU-001',
    title:       'Blue Running Shoes',
    description: 'Lightweight everyday trainers.',
    link:        'https://store.test/p/blue-shoes',
    imageLink:   'https://store.test/img/blue-shoes.jpg',
    price:       49.99,
    currency:    'EUR',
    availability: FeedItem::IN_STOCK,
    extra: [
        'brand'                   => 'Acme',
        'gtin'                    => '0123456789012',
        'google_product_category' => 'Apparel & Accessories > Shoes',
    ],
));

file_put_contents('feed.xml', $generator->generate());
// or: $generator->save('feed.xml');
```

### Meta / Facebook (CSV)

```php
use Saeed\FeedGenerator\Writer\CsvWriter;

$csv = $generator->using(new CsvWriter())->generate();
file_put_contents('feed.csv', $csv);
```

### Feeding from Magento / a database

```php
foreach ($productCollection as $product) {
    $generator->add(new FeedItem(
        id:          $product->getSku(),
        title:       $product->getName(),
        description: strip_tags($product->getDescription() ?? ''),
        link:        $product->getProductUrl(),
        imageLink:   $imageBaseUrl . $product->getImage(),
        price:       (float) $product->getFinalPrice(),
        availability: $product->isSalable() ? FeedItem::IN_STOCK : FeedItem::OUT_OF_STOCK,
    ));
}
```

## Tests

```bash
composer install
composer test
```

## Extending

Implement `WriterInterface` to add a new format (e.g. a Bing or TikTok feed) —
no changes to the rest of the library required.

## License
MIT © Saeed Sanaeefar
