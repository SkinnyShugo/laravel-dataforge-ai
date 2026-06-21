<?php

namespace Skinny\DataForgeAI\Extraction;

use Skinny\DataForgeAI\DataForgeManager;

class Extractor
{
    protected string $sourceType = 'text';

    protected ?string $url = null;

    protected ?string $content = null;

    protected array $schema = [];

    protected array $policy = [];

    protected string $provider = 'huggingface-agent';

    public function __construct(protected DataForgeManager $manager)
    {
    }

    public function fromUrl(string $url): static
    {
        $this->sourceType = 'url';
        $this->url = $url;

        return $this;
    }

    public function fromText(string $content): static
    {
        $this->sourceType = 'text';
        $this->content = $content;

        return $this;
    }

    public function schema(array $schema): static
    {
        $this->schema = $schema;

        return $this;
    }

    public function using(string $provider): static
    {
        $this->provider = $provider;

        return $this;
    }

    public function withPolicy(array $policy): static
    {
        $this->policy = $policy + $this->policy;

        return $this;
    }

    public function preview(): array
    {
        return $this->run();
    }

    public function run(): array
    {
        $provider = $this->manager->provider($this->provider);
        $payload = [
            'source_type' => $this->sourceType,
            'url' => $this->url,
            'content' => $this->content,
            'schema' => $this->schema,
            'policy' => $this->policy + config('dataforge-ai.scraping', []),
        ];

        if (method_exists($provider, 'extract')) {
            return $provider->extract($payload);
        }

        return $provider->structured([
            ['role' => 'user', 'content' => $this->content ?? $this->url ?? ''],
        ], $this->schema);
    }
}
