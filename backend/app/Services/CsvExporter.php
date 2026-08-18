<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Minimal dependency-free CSV exporter used by the admin dashboard
 * (donations, volunteers, newsletter subscribers, contacts).
 */
class CsvExporter
{
    /**
     * @param  Collection<int, mixed>  $rows
     * @param  array<string, string>  $headers  column label => accessor (dot notation or callback)
     */
    public function download(string $filename, Collection $rows, array $headers): StreamedResponse
    {
        return response()->streamDownload(function () use ($rows, $headers) {
            $stream = fopen('php://output', 'w');

            fwrite($stream, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($stream, array_keys($headers));

            foreach ($rows as $row) {
                $line = [];

                foreach ($headers as $accessor) {
                    $line[] = $this->value($row, $accessor);
                }

                fputcsv($stream, $line);
            }

            fclose($stream);
        }, Str::slug($filename).'.csv', ['Content-Type' => 'text/csv']);
    }

    protected function value(mixed $row, string $accessor): mixed
    {
        $object = is_object($row) ? $row : (object) $row;

        return data_get($object, $accessor, '');
    }
}
