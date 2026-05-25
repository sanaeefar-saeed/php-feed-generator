<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Writer;

use DOMDocument;
use DOMElement;
use Saeed\FeedGenerator\Feed\FeedItem;

/**
 * Produces a Google Shopping RSS 2.0 feed with the `g:` namespace.
 */
final class GoogleXmlWriter implements WriterInterface
{
    private const NS = 'http://base.google.com/ns/1.0';

    public function __construct(
        private readonly string $title = 'Product Feed',
        private readonly string $link = '',
        private readonly string $description = 'Generated product feed',
    ) {
    }

    public function write(iterable $items): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $rss = $dom->createElement('rss');
        $rss->setAttribute('version', '2.0');
        $rss->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:g', self::NS);
        $dom->appendChild($rss);

        $channel = $dom->createElement('channel');
        $channel->appendChild($dom->createElement('title', $this->escape($this->title)));
        $channel->appendChild($dom->createElement('link', $this->escape($this->link)));
        $channel->appendChild($dom->createElement('description', $this->escape($this->description)));
        $rss->appendChild($channel);

        foreach ($items as $item) {
            $channel->appendChild($this->buildItem($dom, $item));
        }

        return (string) $dom->saveXML();
    }

    public function contentType(): string
    {
        return 'application/xml; charset=UTF-8';
    }

    private function buildItem(DOMDocument $dom, FeedItem $item): DOMElement
    {
        $node = $dom->createElement('item');
        foreach ($item->toArray() as $key => $value) {
            // RSS core fields use no namespace; everything else uses the g: prefix.
            // The prefix is declared once on the root <rss>, so we use a qualified
            // name here to avoid redeclaring xmlns:g on every single element.
            $core = in_array($key, ['title', 'link', 'description'], true);
            $element = $dom->createElement($core ? $key : 'g:' . $key);
            $element->appendChild($dom->createTextNode((string) $value));
            $node->appendChild($element);
        }

        return $node;
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
