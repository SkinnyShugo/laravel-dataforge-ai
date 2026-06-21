<?php

namespace Skinny\DataForgeAI\Providers;

class HuggingFaceAgentProvider extends HuggingFaceLocalProvider
{
    public function extract(array $payload): array
    {
        return $this->request('extract', $payload);
    }

    public function runAgent(array $payload): array
    {
        return $this->request('agent/run', $payload);
    }

    public function mcpTools(array $payload = []): array
    {
        return $this->request('mcp/tools', $payload);
    }

    public function mcpCall(array $payload): array
    {
        return $this->request('mcp/call', $payload);
    }

    public function train(array $payload): array
    {
        return $this->request('train/start', $payload);
    }
}
