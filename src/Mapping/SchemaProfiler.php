<?php

namespace Skinny\DataForgeAI\Mapping;

class SchemaProfiler
{
    public function profile(array $rows): array
    {
        $columns = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            foreach ($row as $column => $value) {
                $columns[$column]['name'] = (string) $column;
                $columns[$column]['samples'][] = $value;
            }
        }

        foreach ($columns as $column => $meta) {
            $samples = array_slice(array_values(array_filter($meta['samples'], fn ($value) => $value !== null && $value !== '')), 0, 5);
            $columns[$column] = [
                'name' => (string) $column,
                'type_guess' => $this->guessType($samples),
                'missing_count' => count(array_filter($meta['samples'], fn ($value) => $value === null || $value === '')),
                'samples' => $samples,
            ];
        }

        return [
            'row_count' => count($rows),
            'columns' => array_values($columns),
        ];
    }

    protected function guessType(array $samples): string
    {
        if ($samples === []) {
            return 'unknown';
        }

        if ($this->all($samples, fn ($value) => is_numeric(str_replace([',', 'R', '$', ' '], '', (string) $value)))) {
            return 'number';
        }

        if ($this->all($samples, fn ($value) => filter_var($value, FILTER_VALIDATE_EMAIL))) {
            return 'email';
        }

        if ($this->all($samples, fn ($value) => strtotime((string) $value) !== false)) {
            return 'date';
        }

        if ($this->all($samples, fn ($value) => preg_match('/^\+?\d[\d\s().-]{7,}\d$/', (string) $value))) {
            return 'phone';
        }

        return 'string';
    }

    protected function all(array $values, callable $callback): bool
    {
        foreach ($values as $value) {
            if (! $callback($value)) {
                return false;
            }
        }

        return true;
    }
}
