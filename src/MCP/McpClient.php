<?php

namespace Skinny\DataForgeAI\MCP;

use Illuminate\Support\Facades\Http;
use Skinny\DataForgeAI\DataForgeManager;

class McpClient
{
    protected ?string $server = null;

    protected ?string $tool = null;

    public function __construct(protected DataForgeManager $manager, protected McpServer $localServer)
    {
    }

    public function server(?string $server): static
    {
        $this->server = $server;

        return $this;
    }

    public function tool(string $tool): static
    {
        $this->tool = $tool;

        return $this;
    }

    public function tools(): array
    {
        if (! $this->server) {
            return $this->localServer->listTools();
        }

        $server = config("dataforge-ai.mcp.servers.{$this->server}");

        if (! $server) {
            throw new \InvalidArgumentException("MCP server [{$this->server}] is not configured.");
        }

        return Http::timeout($server['timeout'] ?? 30)
            ->withHeaders($server['headers'] ?? [])
            ->get(rtrim($server['url'], '/').'/tools')
            ->throw()
            ->json('tools', []);
    }

    public function call(array $arguments = []): array
    {
        if (! $this->tool) {
            throw new \LogicException('An MCP tool must be selected before calling it.');
        }

        if (! config("dataforge-ai.mcp.tools.".str_replace('dataforge.', '', $this->tool), false)) {
            throw new \RuntimeException("MCP tool [{$this->tool}] is disabled.");
        }

        if (! $this->server) {
            return $this->callLocal($this->tool, $arguments);
        }

        $server = config("dataforge-ai.mcp.servers.{$this->server}");

        return Http::timeout($server['timeout'] ?? 60)
            ->withHeaders($server['headers'] ?? [])
            ->post(rtrim($server['url'], '/').'/call', [
                'name' => $this->tool,
                'arguments' => $arguments,
            ])
            ->throw()
            ->json();
    }

    protected function callLocal(string $tool, array $arguments): array
    {
        return match ($tool) {
            'dataforge.extract_url' => $this->manager->extract()
                ->fromUrl($arguments['url'])
                ->schema($arguments['schema'])
                ->withPolicy($arguments['policy'] ?? [])
                ->run(),
            'dataforge.map_schema' => $this->manager->mapper()
                ->from([['content' => $arguments['content'] ?? '']])
                ->toSchema($arguments['schema'] ?? [])
                ->using($arguments['provider'] ?? config('dataforge-ai.default_provider'))
                ->suggest(),
            'dataforge.export_training_data' => [
                'path' => config('dataforge-ai.training.dataset_path'),
                'count' => $this->manager->training()->exportJsonl($arguments['task'] ?? 'mapping', config('dataforge-ai.training.dataset_path')),
            ],
            default => throw new \InvalidArgumentException("Local MCP tool [{$tool}] is not implemented."),
        };
    }
}
