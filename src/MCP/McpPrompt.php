<?php

namespace Skinny\DataForgeAI\MCP;

class McpPrompt
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
        public readonly string $template,
    ) {
    }
}
