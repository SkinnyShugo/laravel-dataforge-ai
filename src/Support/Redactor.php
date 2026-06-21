<?php

namespace Skinny\DataForgeAI\Support;

class Redactor
{
    public function rows(array $rows): array
    {
        return array_map(fn ($row) => is_array($row) ? $this->array($row) : $row, $rows);
    }

    public function array(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->array($value);

                continue;
            }

            if (! is_string($value)) {
                continue;
            }

            $value = preg_replace('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', '[redacted-email]', $value);
            $value = preg_replace('/(?<!\d)(?:\+?\d[\d\s().-]{7,}\d)(?!\d)/', '[redacted-phone]', $value);
            $value = preg_replace('/(?<!\d)\d{13}(?!\d)/', '[redacted-id]', $value);

            $data[$key] = $value;
        }

        return $data;
    }
}
