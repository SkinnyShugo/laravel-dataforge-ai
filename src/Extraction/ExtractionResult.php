<?php

namespace Skinny\DataForgeAI\Extraction;

class ExtractionResult
{
    public function __construct(public readonly array $payload)
    {
    }

    public function records(): array
    {
        return $this->payload['records'] ?? [];
    }

    public function warnings(): array
    {
        return $this->payload['warnings'] ?? [];
    }

    public function toArray(): array
    {
        return $this->payload;
    }
}
