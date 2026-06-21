<?php

namespace Skinny\DataForgeAI\Support;

class JsonSchemaBuilder
{
    public function mappingSuggestionSchema(): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'properties' => [
                'mappings' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'properties' => [
                            'source_column' => ['type' => 'string'],
                            'target_field' => ['type' => 'string'],
                            'confidence' => ['type' => 'number', 'minimum' => 0, 'maximum' => 1],
                            'transformation' => ['type' => ['string', 'null']],
                            'nullable' => ['type' => 'boolean'],
                            'notes' => ['type' => 'string'],
                        ],
                        'required' => ['source_column', 'target_field', 'confidence', 'transformation', 'nullable', 'notes'],
                    ],
                ],
                'unmapped_columns' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
                'missing_required_fields' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
            ],
            'required' => ['mappings', 'unmapped_columns', 'missing_required_fields'],
        ];
    }
}
