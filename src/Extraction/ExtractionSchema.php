<?php

namespace Skinny\DataForgeAI\Extraction;

class ExtractionSchema
{
    public function __construct(public readonly array $fields)
    {
    }

    public function toArray(): array
    {
        return $this->fields;
    }
}
