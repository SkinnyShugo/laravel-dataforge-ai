<?php

namespace Skinny\DataForgeAI\Training;

class ModelManager
{
    protected array $payload = [];

    public function train(): static
    {
        $this->payload['action'] = 'train';

        return $this;
    }

    public function base(string $base): static
    {
        $this->payload['base'] = $base;

        return $this;
    }

    public function dataset(string $dataset): static
    {
        $this->payload['dataset'] = $dataset;

        return $this;
    }

    public function output(string $output): static
    {
        $this->payload['output'] = $output;

        return $this;
    }

    public function payload(): array
    {
        return $this->payload;
    }
}
