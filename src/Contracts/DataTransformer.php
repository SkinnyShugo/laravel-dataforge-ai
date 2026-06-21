<?php

namespace Skinny\DataForgeAI\Contracts;

interface DataTransformer
{
    public function transform(mixed $value, array $row = [], array $options = []): mixed;
}
