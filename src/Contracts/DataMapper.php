<?php

namespace Skinny\DataForgeAI\Contracts;

interface DataMapper
{
    public function from(array $preview): static;

    public function toSchema(array|string $schema): static;

    public function using(?string $provider): static;

    public function suggest(array $options = []): array;
}
