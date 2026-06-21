<?php

namespace Skinny\DataForgeAI\MCP;

class McpTool
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly array $inputSchema = [],
        public readonly bool $requiresApproval = false,
    ) {
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'inputSchema' => $this->inputSchema,
            'requiresApproval' => $this->requiresApproval,
        ];
    }
}
