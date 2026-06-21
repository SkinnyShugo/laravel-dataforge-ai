<?php

namespace Skinny\DataForgeAI\Mapping;

class MappingSuggestion
{
    public function __construct(public array $payload)
    {
    }

    public function mappings(): array
    {
        return $this->payload['mappings'] ?? [];
    }

    public function confidence(): float
    {
        $mappings = $this->mappings();

        if ($mappings === []) {
            return 0.0;
        }

        return array_sum(array_column($mappings, 'confidence')) / count($mappings);
    }

    public function toArray(): array
    {
        return $this->payload;
    }
}
