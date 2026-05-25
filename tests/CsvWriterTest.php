<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Tests;

use PHPUnit\Framework\TestCase;
use Saeed\FeedGenerator\Feed\FeedItem;
use Saeed\FeedGenerator\FeedGenerator;
use Saeed\FeedGenerator\Writer\CsvWriter;

final class CsvWriterTest extends TestCase
{
    public function testWritesHeaderAndRows(): void
    {
        $gen = new FeedGenerator(new CsvWriter());
        $gen->addMany([
            new FeedItem('1', 'A', 'desc', 'l', 'i', 10.0),
            new FeedItem('2', 'B', 'desc', 'l', 'i', 20.0, extra: ['brand' => 'Acme']),
        ]);

        $csv = $gen->generate();
        $lines = array_values(array_filter(explode("\n", trim($csv))));

        $this->assertStringContainsString('id,title,description', $lines[0]);
        $this->assertStringContainsString('brand', $lines[0]);
        $this->assertCount(3, $lines); // header + 2 rows
        $this->assertSame(2, $gen->count());
    }
}
