<?php

namespace Skinny\DataForgeAI\Transformations;

use Skinny\DataForgeAI\Contracts\DataTransformer;

class NormalizeCurrency implements DataTransformer
{
    public function transform(mixed $value, array $row = [], array $options = []): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        $normalized = preg_replace('/[^\d.\-]/', '', str_replace(',', '', (string) $value));

        return $normalized === '' ? null : (float) $normalized;
    }
}
