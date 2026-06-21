<?php

namespace Skinny\DataForgeAI\Pipelines;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Skinny\DataForgeAI\Contracts\DataConnector;
use Skinny\DataForgeAI\Contracts\DataTransformer;
use Skinny\DataForgeAI\DataForgeManager;

class DataPipeline
{
    protected ?DataConnector $source = null;

    protected array $targetSchema = [];

    protected ?string $provider = null;

    protected array $transformations = [];

    protected ?string $table = null;

    protected ?string $model = null;

    public function __construct(protected DataForgeManager $manager, protected ?string $name = null)
    {
    }

    public function source(string|DataConnector $source, array $options = []): static
    {
        $this->source = is_string($source) ? $this->manager->connector($source, $options) : $source->configure($options);

        return $this;
    }

    public function profile(): static
    {
        return $this;
    }

    public function mapTo(array $schema): static
    {
        $this->targetSchema = $schema;

        return $this;
    }

    public function usingAI(?string $provider): static
    {
        $this->provider = $provider;

        return $this;
    }

    public function transform(array $transformations = []): static
    {
        $this->transformations = $transformations;

        return $this;
    }

    public function validate(): static
    {
        return $this;
    }

    public function saveTo(string $table): static
    {
        $this->table = $table;

        return $this;
    }

    public function saveToModel(string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function run(): array
    {
        if (! $this->source) {
            throw new \LogicException('A DataForge pipeline requires a source.');
        }

        $suggestion = $this->manager->mapper()
            ->from($this->source->preview(config('dataforge-ai.mapping.preview_rows')))
            ->toSchema($this->targetSchema)
            ->using($this->provider)
            ->suggest();

        $mappingRules = $suggestion['suggestion']['mappings'] ?? [];
        $rowsRead = 0;
        $rowsValid = 0;
        $rowsFailed = 0;
        $payload = [];

        foreach ($this->source->read() as $row) {
            $rowsRead++;
            $mapped = $this->mapRow((array) $row, $mappingRules);
            $validator = Validator::make($mapped, $this->targetSchema);

            if ($validator->fails()) {
                $rowsFailed++;

                continue;
            }

            $rowsValid++;
            $payload[] = $mapped;
        }

        $this->persist($payload);

        return [
            'name' => $this->name,
            'rows_read' => $rowsRead,
            'rows_valid' => $rowsValid,
            'rows_failed' => $rowsFailed,
            'mapping' => $suggestion['suggestion'],
        ];
    }

    protected function mapRow(array $row, array $mappingRules): array
    {
        $mapped = [];

        foreach ($mappingRules as $rule) {
            $target = $rule['target_field'] ?? null;
            $source = $rule['source_column'] ?? null;

            if (! $target || ! $source) {
                continue;
            }

            $value = $row[$source] ?? null;
            $transform = $this->transformations[$target] ?? $rule['transformation'] ?? null;

            if ($transform) {
                $value = $this->applyTransformation($transform, $value, $row);
            }

            $mapped[$target] = $value;
        }

        return $mapped;
    }

    protected function applyTransformation(string $name, mixed $value, array $row): mixed
    {
        $class = config("dataforge-ai.transformations.{$name}");

        if (! $class || ! class_exists($class)) {
            return $value;
        }

        $transformer = app($class);

        return $transformer instanceof DataTransformer ? $transformer->transform($value, $row) : $value;
    }

    protected function persist(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        if ($this->model) {
            foreach ($rows as $row) {
                $this->model::query()->create($row);
            }

            return;
        }

        if ($this->table) {
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table($this->table)->insert($chunk);
            }
        }
    }
}
