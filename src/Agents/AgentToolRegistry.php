<?php

namespace Skinny\DataForgeAI\Agents;

class AgentToolRegistry
{
    protected array $tools = [];

    public function register(string $name, callable $handler, array $schema = [], bool $requiresApproval = false): static
    {
        $this->tools[$name] = compact('name', 'handler', 'schema', 'requiresApproval');

        return $this;
    }

    public function all(): array
    {
        return array_values(array_map(fn ($tool) => [
            'name' => $tool['name'],
            'inputSchema' => $tool['schema'],
            'requiresApproval' => $tool['requiresApproval'],
        ], $this->tools));
    }

    public function call(string $name, array $arguments = []): mixed
    {
        if (! isset($this->tools[$name])) {
            throw new \InvalidArgumentException("Agent tool [{$name}] is not registered.");
        }

        return ($this->tools[$name]['handler'])($arguments);
    }
}
