<?php

declare(strict_types=1);

namespace Saeed\FeedGenerator\Writer;

use Saeed\FeedGenerator\Feed\FeedItem;

/**
 * Produces a CSV feed (suitable for Meta / Facebook Commerce Manager uploads).
 * The header is the union of all keys present across the items.
 */
final class CsvWriter implements WriterInterface
{
    public function __construct(
        private readonly string $delimiter = ',',
    ) {
    }

    public function write(iterable $items): string
    {
        $rows = [];
        $columns = [];

        foreach ($items as $item) {
            $data = $item->toArray();
            $rows[] = $data;
            foreach (array_keys($data) as $key) {
                $columns[$key] = true;
            }
        }

        $header = array_keys($columns);
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $header, $this->delimiter);

        foreach ($rows as $row) {
            $line = array_map(static fn (string $col) => $row[$col] ?? '', $header);
            fputcsv($handle, $line, $this->delimiter);
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    public function contentType(): string
    {
        return 'text/csv; charset=UTF-8';
    }
}
