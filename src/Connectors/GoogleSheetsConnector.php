<?php

namespace Skinny\DataForgeAI\Connectors;

use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Skinny\DataForgeAI\Contracts\DataConnector;

class GoogleSheetsConnector implements DataConnector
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

    public function spreadsheet(string $spreadsheetId): static
    {
        $this->options['spreadsheet_id'] = $spreadsheetId;

        return $this;
    }

    public function range(string $range): static
    {
        $this->options['range'] = $range;

        return $this;
    }

    public function headerRow(bool $enabled = true): static
    {
        $this->options['header_row'] = $enabled;

        return $this;
    }

    public function preview(int $limit = 10): array
    {
        $rows = $this->readRows();

        if (($this->options['header_row'] ?? true) && count($rows) > 0) {
            $headers = array_shift($rows);

            return array_slice($this->associateRows($headers, $rows), 0, $limit);
        }

        return array_slice($rows, 0, $limit);
    }

    public function read(array $options = []): iterable
    {
        $this->configure($options);
        $rows = $this->readRows();

        if (($this->options['header_row'] ?? true) && count($rows) > 0) {
            $headers = array_shift($rows);

            yield from $this->associateRows($headers, $rows);

            return;
        }

        yield from $rows;
    }

    public function write(array $rows, array $options = []): bool
    {
        $this->configure($options);

        $valueRange = new ValueRange([
            'values' => $this->flattenRows($rows),
        ]);

        $this->service()->spreadsheets_values->update(
            $this->required('spreadsheet_id'),
            $this->required('write_range', $this->options['range'] ?? null),
            $valueRange,
            ['valueInputOption' => $this->options['value_input_option'] ?? 'USER_ENTERED']
        );

        return true;
    }

    public function columns(): array
    {
        $rows = $this->readRows();

        if (($this->options['header_row'] ?? true) && count($rows) > 0) {
            return array_values(array_map('strval', $rows[0]));
        }

        $first = $rows[0] ?? [];

        return array_map(fn ($index) => 'column_'.$index + 1, array_keys($first));
    }

    protected function readRows(): array
    {
        $result = $this->service()->spreadsheets_values->get(
            $this->required('spreadsheet_id'),
            $this->required('range')
        );

        return $result->getValues() ?? [];
    }

    protected function service(): Sheets
    {
        $client = new Client();
        $client->setScopes($this->config['scopes']);

        $credentials = $this->options['credentials_path'] ?? $this->config['credentials_path'] ?? null;

        if ($credentials) {
            $client->setAuthConfig($credentials);
        } else {
            $client->useApplicationDefaultCredentials();
        }

        return new Sheets($client);
    }

    protected function associateRows(array $headers, array $rows): array
    {
        $headers = array_map(fn ($header) => trim((string) $header), $headers);

        return array_map(function (array $row) use ($headers) {
            $associated = [];

            foreach ($headers as $index => $header) {
                $associated[$header] = $row[$index] ?? null;
            }

            return $associated;
        }, $rows);
    }

    protected function flattenRows(array $rows): array
    {
        if ($rows === []) {
            return [];
        }

        $first = reset($rows);

        if (! is_array($first) || array_is_list($first)) {
            return $rows;
        }

        $headers = array_keys($first);
        $values = [$headers];

        foreach ($rows as $row) {
            $values[] = array_map(fn ($header) => $row[$header] ?? null, $headers);
        }

        return $values;
    }

    protected function required(string $key, ?string $fallback = null): string
    {
        $value = $this->options[$key] ?? $fallback;

        if (! is_string($value) || $value === '') {
            throw new \InvalidArgumentException("Google Sheets connector requires [{$key}].");
        }

        return $value;
    }
}
