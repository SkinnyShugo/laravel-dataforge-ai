<?php

namespace Skinny\DataForgeAI\Extraction;

class ConfidenceScorer
{
    public function score(array $records, array $schema): float
    {
        if ($records === []) {
            return 0.0;
        }

        $fields = array_keys($schema);
        $filled = 0;
        $total = max(count($fields) * count($records), 1);

        foreach ($records as $record) {
            foreach ($fields as $field) {
                if (($record[$field] ?? null) !== null && ($record[$field] ?? '') !== '') {
                    $filled++;
                }
            }
        }

        return round($filled / $total, 4);
    }
}
