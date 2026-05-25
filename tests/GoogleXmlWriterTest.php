<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Tests;

use PHPUnit\Framework\TestCase;
use Saeed\FeedGenerator\Feed\FeedItem;
use Saeed\FeedGenerator\FeedGenerator;
use Saeed\FeedGenerator\Writer\GoogleXmlWriter;

final class GoogleXmlWriterTest extends TestCase
{
    public function testProducesValidNamespacedXml(): void
    {
        $gen = new FeedGenerator(new GoogleXmlWriter('My Store', 'https://store.test'));
        $gen->add(new FeedItem(
            id: 'SKU1',
            title: 'Blue Shoes',
            description: 'Comfy',
            link: 'https://store.test/p/1',
            imageLink: 'https://store.test/img/1.jpg',
            price: 49.99,
            extra: ['brand' => 'Acme'],
        ));

        $xml = $gen->generate();

        $this->assertStringContainsString('xmlns:g="http://base.google.com/ns/1.0"', $xml);
        $this->assertStringContainsString('<g:id>SKU1</g:id>', $xml);
        $this->assertStringContainsString('<g:price>49.99 USD</g:price>', $xml);
        $this->assertStringContainsString('<g:brand>Acme</g:brand>', $xml);

        // Must parse as well-formed XML.
        $doc = new \DOMDocument();
        $this->assertTrue($doc->loadXML($xml));
    }

    public function testEscapesSpecialCharacters(): void
    {
        $gen = new FeedGenerator(new GoogleXmlWriter());
        $gen->add(new FeedItem('1', 'Tom & Jerry <toys>', 'D', 'l', 'i', 1.0));

        $xml = $gen->generate();
        $doc = new \DOMDocument();
        $this->assertTrue($doc->loadXML($xml), 'Special chars should not break XML');
    }
}
