<?php

namespace Skinny\DataForgeAI\Agents;

class AgentTask
{
    public function __construct(
        public readonly string $task,
        public readonly ?string $url = null,
        public readonly ?string $content = null,
        public readonly array $schema = [],
        public readonly array $policy = [],
        public readonly array $options = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'task' => $this->task,
            'url' => $this->url,
            'content' => $this->content,
            'schema' => $this->schema,
            'policy' => $this->policy,
            'options' => $this->options,
        ];
    }
}
