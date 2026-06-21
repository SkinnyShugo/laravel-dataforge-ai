<?php

namespace Skinny\DataForgeAI\Transformations;

use Skinny\DataForgeAI\Contracts\DataTransformer;

class TrimStrings implements DataTransformer
{
    public function transform(mixed $value, array $row = [], array $options = []): mixed
    {
        return is_string($value) ? trim($value) : $value;
    }
}
