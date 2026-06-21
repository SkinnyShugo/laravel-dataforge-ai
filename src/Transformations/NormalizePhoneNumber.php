<?php

namespace Skinny\DataForgeAI\Transformations;

use Skinny\DataForgeAI\Contracts\DataTransformer;

class NormalizePhoneNumber implements DataTransformer
{
    public function transform(mixed $value, array $row = [], array $options = []): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        $phone = preg_replace('/[^\d+]/', '', (string) $value);

        if (($options['country'] ?? null) === 'ZA' && str_starts_with($phone, '0')) {
            return '+27'.substr($phone, 1);
        }

        return $phone;
    }
}
