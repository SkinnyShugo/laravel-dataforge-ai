<?php

namespace Skinny\DataForgeAI\Contracts;

interface DataConnector
{
    public function configure(array $options): static;

    public function preview(int $limit = 10): array;

    public function read(array $options = []): iterable;

    public function write(array $rows, array $options = []): bool;

    public function columns(): array;
}
