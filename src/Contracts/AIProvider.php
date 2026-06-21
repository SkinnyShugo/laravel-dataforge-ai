<?php

namespace Skinny\DataForgeAI\Contracts;

interface AIProvider
{
    public function chat(array $messages, array $options = []): array;

    public function structured(array $messages, array $schema, array $options = []): array;

    public function embed(string|array $input, array $options = []): array;
}
