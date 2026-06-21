<?php

namespace Skinny\DataForgeAI\Agents;

class AgentMemory
{
    protected array $events = [];

    public function remember(string $type, array $payload): void
    {
        $this->events[] = [
            'type' => $type,
            'payload' => $payload,
            'created_at' => now()->toISOString(),
        ];
    }

    public function all(): array
    {
        return $this->events;
    }
}
