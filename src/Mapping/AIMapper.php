<?php

namespace Skinny\DataForgeAI\Mapping;

use Skinny\DataForgeAI\Contracts\DataMapper;
use Skinny\DataForgeAI\DataForgeManager;
use Skinny\DataForgeAI\Support\AIRequestLogger;
use Skinny\DataForgeAI\Support\JsonSchemaBuilder;
use Skinny\DataForgeAI\Support\Redactor;

class AIMapper implements DataMapper
{
    protected array $preview = [];

    protected array|string $targetSchema = [];

    protected ?string $provider = null;

    public function __construct(
        protected DataForgeManager $manager,
        protected SchemaProfiler $profiler,
        protected JsonSchemaBuilder $schemas,
        protected Redactor $redactor,
        protected AIRequestLogger $logger
    ) {
    }

    public function from(array $preview): static
    {
        $this->preview = $preview;

        return $this;
    }

    public function toSchema(array|string $schema): static
    {
        $this->targetSchema = $schema;

        return $this;
    }

    public function using(?string $provider): static
    {
        $this->provider = $provider;

        return $this;
    }

    public function suggest(array $options = []): array
    {
        $preview = config('dataforge-ai.security.redact_pii_before_ai')
            ? $this->redactor->rows($this->preview)
            : $this->preview;

        $messages = [
            [
                'role' => 'system',
                'content' => 'You are a data mapping assistant. Return only a mapping plan that matches the provided JSON schema.',
            ],
            [
                'role' => 'user',
                'content' => json_encode([
                    'task' => 'Map source columns to the target schema. Suggest transformations for cleaning data before import.',
                    'source_profile' => $this->profiler->profile($preview),
                    'preview_rows' => $preview,
                    'target_schema' => $this->resolveSchema($this->targetSchema),
                    'allowed_transformations' => array_keys(config('dataforge-ai.transformations', [])),
                ], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR),
            ],
        ];

        $response = $this->manager
            ->provider($this->provider)
            ->structured($messages, $this->schemas->mappingSuggestionSchema(), $options);

        $this->logger->log(
            $this->provider ?? config('dataforge-ai.default_provider'),
            'mapping',
            $messages,
            $response,
            $options['model'] ?? null
        );

        return [
            'provider' => $this->provider ?? config('dataforge-ai.default_provider'),
            'profile' => $this->profiler->profile($preview),
            'suggestion' => $response['data'] ?? [],
            'raw' => $response['raw'] ?? $response,
            'usage' => $response['usage'] ?? null,
        ];
    }

    protected function resolveSchema(array|string $schema): array|string
    {
        if (is_string($schema) && class_exists($schema) && method_exists($schema, 'schema')) {
            return $schema::schema();
        }

        return $schema;
    }
}
