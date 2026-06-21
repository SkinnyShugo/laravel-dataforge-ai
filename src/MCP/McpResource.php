<?php

namespace Skinny\DataForgeAI\MCP;

class McpResource
{
    public function __construct(
        public readonly string $uri,
        public readonly string $name,
        public readonly string $mimeType = 'application/json',
    ) {
    }
}
