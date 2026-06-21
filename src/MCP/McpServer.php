<?php

namespace Skinny\DataForgeAI\MCP;

class McpServer
{
    public function tools(): array
    {
        return [
            new McpTool('dataforge.extract_url', 'Extract structured records from a public URL.', [
                'type' => 'object',
                'properties' => [
                    'url' => ['type' => 'string'],
                    'schema' => ['type' => 'object'],
                    'max_pages' => ['type' => 'integer', 'default' => 1],
                ],
                'required' => ['url', 'schema'],
            ], true),
            new McpTool('dataforge.map_schema', 'Map source fields to a target schema.', [
                'type' => 'object',
                'properties' => [
                    'content' => ['type' => 'string'],
                    'schema' => ['type' => 'object'],
                ],
                'required' => ['content', 'schema'],
            ]),
            new McpTool('dataforge.export_training_data', 'Export approved DataForge training examples.', [
                'type' => 'object',
                'properties' => [
                    'task' => ['type' => 'string', 'default' => 'mapping'],
                ],
            ]),
        ];
    }

    public function listTools(): array
    {
        return array_map(fn (McpTool $tool) => $tool->toArray(), $this->tools());
    }
}
