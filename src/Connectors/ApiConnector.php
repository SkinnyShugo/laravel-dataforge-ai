<?php

namespace Skinny\DataForgeAI\Connectors;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\Contracts\DataConnector;

class ApiConnector implements DataConnector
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

    public function endpoint(string $url): static
    {
        $this->options['url'] = $url;

        return $this;
    }

    public function preview(int $limit = 10): array
    {
        return array_slice(iterator_to_array($this->read()), 0, $limit);
    }

    public function read(array $options = []): iterable
    {
        $this->configure($options);

        $response = Http::withHeaders($this->options['headers'] ?? [])
            ->timeout($this->options['timeout'] ?? 60)
            ->get($this->required('url'), $this->options['query'] ?? [])
            ->throw()
            ->json();

        $rows = data_get($response, $this->options['data_path'] ?? null, $response);

        yield from is_array($rows) ? $rows : [];
    }

    public function write(array $rows, array $options = []): bool
    {
        $this->configure($options);

        Http::withHeaders($this->options['headers'] ?? [])
            ->timeout($this->options['timeout'] ?? 60)
            ->post($this->required('url'), $rows)
            ->throw();

        return true;
    }

    public function columns(): array
    {
        $first = $this->preview(1)[0] ?? [];

        return is_array($first) ? array_keys($first) : [];
    }

    protected function required(string $key): string
    {
        $value = $this->options[$key] ?? null;

        if (! is_string($value) || $value === '') {
            throw new \InvalidArgumentException("API connector requires [{$key}].");
        }

        return $value;
    }
}
