<?php

namespace Skinny\DataForgeAI\Agents;

use Skinny\DataForgeAI\DataForgeManager;

class DataAgent
{
    protected string $task = '';

    protected ?string $url = null;

    protected ?string $content = null;

    protected array $schema = [];

    protected array $policy = [];

    protected array $options = [];

    protected string $provider = 'huggingface-agent';

    public function __construct(protected DataForgeManager $manager)
    {
    }

    public function task(string $task): static
    {
        $this->task = $task;

        return $this;
    }

    public function url(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function content(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function schema(array $schema): static
    {
        $this->schema = $schema;

        return $this;
    }

    public function withPolicy(array $policy): static
    {
        $this->policy = $policy + $this->policy;

        return $this;
    }

    public function using(string $provider): static
    {
        $this->provider = $provider;

        return $this;
    }

    public function options(array $options): static
    {
        $this->options = $options + $this->options;

        return $this;
    }

    public function run(): array
    {
        $provider = $this->manager->provider($this->provider);
        $payload = (new AgentTask($this->task, $this->url, $this->content, $this->schema, $this->policy, $this->options))->toArray();

        if (method_exists($provider, 'runAgent')) {
            return $provider->runAgent($payload);
        }

        return $provider->structured([
            ['role' => 'user', 'content' => $this->task."\n\n".$this->content],
        ], $this->schema, $this->options);
    }
}
