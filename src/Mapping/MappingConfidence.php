<?php

namespace Skinny\DataForgeAI\Mapping;

class MappingConfidence
{
    public function __construct(public readonly float $minimum)
    {
    }

    public function passes(array $suggestion): bool
    {
        $mappings = $suggestion['mappings'] ?? [];

        if ($mappings === []) {
            return false;
        }

        foreach ($mappings as $mapping) {
            if (($mapping['confidence'] ?? 0) < $this->minimum) {
                return false;
            }
        }

        return true;
    }
}
