<?php

namespace Skinny\DataForgeAI\Connectors;

use Illuminate\Support\Facades\DB;
use Skinny\DataForgeAI\Contracts\DataConnector;

class DatabaseConnector implements DataConnector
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

    public function table(string $table): static
    {
        $this->options['table'] = $table;

        return $this;
    }

    public function preview(int $limit = 10): array
    {
        return DB::connection($this->options['connection'] ?? null)
            ->table($this->required('table'))
            ->limit($limit)
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }

    public function read(array $options = []): iterable
    {
        $this->configure($options);

        foreach (DB::connection($this->options['connection'] ?? null)->table($this->required('table'))->cursor() as $row) {
            yield (array) $row;
        }
    }

    public function write(array $rows, array $options = []): bool
    {
        $this->configure($options);

        foreach (array_chunk($rows, $this->options['chunk_size'] ?? 500) as $chunk) {
            DB::connection($this->options['connection'] ?? null)->table($this->required('table'))->insert($chunk);
        }

        return true;
    }

    public function columns(): array
    {
        return array_keys($this->preview(1)[0] ?? []);
    }

    protected function required(string $key): string
    {
        $value = $this->options[$key] ?? null;

        if (! is_string($value) || $value === '') {
            throw new \InvalidArgumentException("Database connector requires [{$key}].");
        }

        return $value;
    }
}
