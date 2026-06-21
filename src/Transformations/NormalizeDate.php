<?php

namespace Skinny\DataForgeAI\Transformations;

use Carbon\Carbon;
use Skinny\DataForgeAI\Contracts\DataTransformer;

class NormalizeDate implements DataTransformer
{
    public function transform(mixed $value, array $row = [], array $options = []): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        return Carbon::parse($value)->format($options['format'] ?? 'Y-m-d');
    }
}
