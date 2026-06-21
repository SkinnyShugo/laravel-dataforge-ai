<?php

namespace Skinny\DataForgeAI\Connectors;

use Skinny\DataForgeAI\Contracts\DataConnector;

class CsvConnector implements DataConnector
{
    protected array $options = [];

    public function __construct(protected string $name, protected array $config)
    {
    }

    public function configure(array $options): static
    {
        $this->options = $options + $this->options;

        return $this;
    }

    public function path(string $path): static
    {
        $this->options['path'] = $path;

        return $this;
    }

    public function preview(int $limit = 10): array
    {
        return array_slice(iterator_to_array($this->read()), 0, $limit);
    }

    public function read(array $options = []): iterable
    {
        $this->configure($options);

        $handle = fopen($this->required('path'), 'rb');
        $headers = null;

        while (($row = fgetcsv($handle, 0, $this->options['delimiter'] ?? ',')) !== false) {
            if (($this->options['header_row'] ?? true) && $headers === null) {
                $headers = array_map(fn ($header) => trim((string) $header), $row);

                continue;
            }

            yield $headers ? array_combine($headers, array_slice(array_pad($row, count($headers), null), 0, count($headers))) : $row;
        }

        fclose($handle);
    }

    public function write(array $rows, array $options = []): bool
    {
        $this->configure($options);

        $handle = fopen($this->required('path'), 'wb');
        $first = reset($rows);

        if (is_array($first) && ! array_is_list($first)) {
            fputcsv($handle, array_keys($first), $this->options['delimiter'] ?? ',');
        }

        foreach ($rows as $row) {
            fputcsv($handle, $row, $this->options['delimiter'] ?? ',');
        }

        fclose($handle);

        return true;
    }

    public function columns(): array
    {
        $handle = fopen($this->required('path'), 'rb');
        $row = fgetcsv($handle, 0, $this->options['delimiter'] ?? ',') ?: [];
        fclose($handle);

        if ($this->options['header_row'] ?? true) {
            return array_map(fn ($header) => trim((string) $header), $row);
        }

        return array_map(fn ($index) => 'column_'.$index + 1, array_keys($row));
    }

    protected function required(string $key): string
    {
        $value = $this->options[$key] ?? null;

        if (! is_string($value) || $value === '') {
            throw new \InvalidArgumentException("CSV connector requires [{$key}].");
        }

        return $value;
    }
}
