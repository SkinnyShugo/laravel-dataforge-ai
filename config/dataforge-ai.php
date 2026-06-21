<?php

$dataForgePythonVenv = storage_path('dataforge-ai/python/.venv');
$dataForgePythonBin = PHP_OS_FAMILY === 'Windows'
    ? $dataForgePythonVenv.'/Scripts/python.exe'
    : $dataForgePythonVenv.'/bin/python';

return [
    'default_provider' => env('DATAFORGE_AI_PROVIDER', 'ollama'),

    'providers' => [
        'ollama' => [
            'driver' => Skinny\DataForgeAI\Providers\OllamaProvider::class,
            'url' => env('OLLAMA_URL', 'http://127.0.0.1:11434'),
            'model' => env('OLLAMA_MODEL', 'llama3.2:1b'),
            'embedding_model' => env('OLLAMA_EMBEDDING_MODEL', 'nomic-embed-text'),
            'timeout' => env('OLLAMA_TIMEOUT', 120),
        ],

        'openai' => [
            'driver' => Skinny\DataForgeAI\Providers\OpenAIProvider::class,
            'api_key' => env('OPENAI_API_KEY'),
            'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
            'model' => env('OPENAI_MODEL', 'gpt-5.5'),
            'embedding_model' => env('OPENAI_EMBEDDING_MODEL', 'text-embedding-3-small'),
            'timeout' => env('OPENAI_TIMEOUT', 120),
        ],

        'gemini' => [
            'driver' => Skinny\DataForgeAI\Providers\GeminiProvider::class,
            'api_key' => env('GEMINI_API_KEY'),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
            'model' => env('GEMINI_MODEL', 'gemini-3.5-flash'),
            'embedding_model' => env('GEMINI_EMBEDDING_MODEL', 'gemini-embedding-001'),
            'timeout' => env('GEMINI_TIMEOUT', 120),
        ],

        'huggingface-local' => [
            'driver' => Skinny\DataForgeAI\Providers\HuggingFaceLocalProvider::class,
            'mode' => env('DATAFORGE_HF_MODE', 'http'),
            'timeout' => env('DATAFORGE_HF_TIMEOUT', 120),
            'python' => [
                'bin' => env('DATAFORGE_PYTHON_BIN', $dataForgePythonBin),
                'venv_path' => env('DATAFORGE_PYTHON_VENV', $dataForgePythonVenv),
                'server_url' => env('DATAFORGE_HF_SERVER_URL', 'http://127.0.0.1:8765'),
            ],
            'model' => [
                'repo_id' => env('DATAFORGE_HF_MODEL', 'distilbert/distilbert-base-uncased-finetuned-sst-2-english'),
                'revision' => env('DATAFORGE_HF_REVISION', 'main'),
                'local_path' => env('DATAFORGE_HF_MODEL_PATH', storage_path('dataforge-ai/models/dataforge-mapper')),
                'task' => env('DATAFORGE_HF_TASK', 'text-classification'),
                'embedding_model' => env('DATAFORGE_HF_EMBEDDING_MODEL', 'sentence-transformers/all-MiniLM-L6-v2'),
            ],
        ],

        'huggingface-agent' => [
            'driver' => Skinny\DataForgeAI\Providers\HuggingFaceAgentProvider::class,
            'mode' => env('DATAFORGE_AGENT_MODE', env('DATAFORGE_HF_MODE', 'http')),
            'timeout' => env('DATAFORGE_AGENT_TIMEOUT', 180),
            'python' => [
                'bin' => env('DATAFORGE_PYTHON_BIN', $dataForgePythonBin),
                'venv_path' => env('DATAFORGE_PYTHON_VENV', $dataForgePythonVenv),
                'server_url' => env('DATAFORGE_AGENT_SERVER_URL', env('DATAFORGE_HF_SERVER_URL', 'http://127.0.0.1:8765')),
            ],
            'model' => [
                'repo_id' => env('DATAFORGE_AGENT_MODEL', env('DATAFORGE_HF_MODEL', 'distilbert/distilbert-base-uncased-finetuned-sst-2-english')),
                'revision' => env('DATAFORGE_AGENT_REVISION', env('DATAFORGE_HF_REVISION', 'main')),
                'local_path' => env('DATAFORGE_AGENT_MODEL_PATH', env('DATAFORGE_HF_MODEL_PATH', storage_path('dataforge-ai/models/dataforge-agent'))),
                'task' => env('DATAFORGE_AGENT_TASK', env('DATAFORGE_HF_TASK', 'text-classification')),
                'embedding_model' => env('DATAFORGE_AGENT_EMBEDDING_MODEL', env('DATAFORGE_HF_EMBEDDING_MODEL', 'sentence-transformers/all-MiniLM-L6-v2')),
            ],
        ],
    ],

    'connectors' => [
        'google_sheets' => [
            'driver' => Skinny\DataForgeAI\Connectors\GoogleSheetsConnector::class,
            'credentials_path' => env('GOOGLE_APPLICATION_CREDENTIALS'),
            'scopes' => ['https://www.googleapis.com/auth/spreadsheets'],
        ],

        'csv' => [
            'driver' => Skinny\DataForgeAI\Connectors\CsvConnector::class,
        ],

        'database' => [
            'driver' => Skinny\DataForgeAI\Connectors\DatabaseConnector::class,
        ],

        'api' => [
            'driver' => Skinny\DataForgeAI\Connectors\ApiConnector::class,
        ],
    ],

    'routes' => [
        'enabled' => env('DATAFORGE_ROUTES_ENABLED', true),
        'prefix' => env('DATAFORGE_ROUTE_PREFIX', 'dataforge'),
        'middleware' => ['api'],
    ],

    'security' => [
        'encrypt_source_config' => true,
        'redact_pii_before_ai' => true,
        'log_ai_requests' => true,
        'external_ai_requires_approval' => true,
        'allowed_external_providers' => ['openai', 'gemini'],
        'local_provider' => 'ollama',
    ],

    'scraping' => [
        'user_agent' => env('DATAFORGE_SCRAPER_USER_AGENT', 'DataForgeAI/1.0 compliant data extraction bot'),
        'respect_robots_txt' => true,
        'max_pages' => 5,
        'delay_seconds' => 3,
        'max_response_bytes' => 500000,
        'allow_private_networks' => false,
        'allowed_domains' => [],
        'blocked_domains' => [],
    ],

    'mcp' => [
        'enabled' => env('DATAFORGE_MCP_ENABLED', false),
        'signed_requests' => true,
        'tools' => [
            'extract_url' => true,
            'preview_source' => true,
            'map_schema' => true,
            'validate_records' => true,
            'export_training_data' => true,
            'save_records' => false,
            'train_model' => false,
            'run_shell' => false,
        ],
        'approval_required' => [
            'save_records',
            'train_model',
            'scrape_url',
            'sync_database',
        ],
        'servers' => [],
    ],

    'training' => [
        'dataset_path' => env('DATAFORGE_TRAINING_DATASET', storage_path('dataforge-ai/training/mappings.jsonl')),
        'model_output_path' => env('DATAFORGE_TRAINING_OUTPUT', storage_path('dataforge-ai/models/dataforge-mapper-custom')),
        'minimum_quality_score' => 0.75,
    ],

    'mapping' => [
        'minimum_confidence' => 0.75,
        'require_human_approval' => true,
        'preview_rows' => 25,
    ],

    'transformations' => [
        'trim' => Skinny\DataForgeAI\Transformations\TrimStrings::class,
        'normalize_phone' => Skinny\DataForgeAI\Transformations\NormalizePhoneNumber::class,
        'currency_to_decimal' => Skinny\DataForgeAI\Transformations\NormalizeCurrency::class,
        'normalize_date' => Skinny\DataForgeAI\Transformations\NormalizeDate::class,
    ],
];
