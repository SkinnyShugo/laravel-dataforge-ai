# DataForge AI for Laravel

DataForge AI is a Laravel package for AI-assisted data engineering: connect to spreadsheets, CSV files, database tables, APIs, and public web pages; profile messy data; ask an AI provider to suggest field mappings; extract structured records; transform and validate rows; then save or publish clean data.

## Install

```bash
composer require skinny/laravel-dataforge-ai
php artisan dataforge-ai:install --migrate
```

Laravel package auto-discovery registers the service provider and `DataForge` facade.

## Configure

Publish config with:

```bash
php artisan vendor:publish --tag=dataforge-ai-config
```

Important environment values:

```dotenv
DATAFORGE_AI_PROVIDER=ollama
OLLAMA_URL=http://127.0.0.1:11434
OLLAMA_MODEL=llama3.2:1b

OPENAI_API_KEY=
OPENAI_MODEL=gpt-5.5

GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.5-flash

DATAFORGE_HF_MODE=http
DATAFORGE_HF_SERVER_URL=http://127.0.0.1:8765
DATAFORGE_HF_MODEL=distilbert/distilbert-base-uncased-finetuned-sst-2-english
DATAFORGE_HF_TASK=text-classification

GOOGLE_APPLICATION_CREDENTIALS=/absolute/path/to/google-service-account.json
```

## Local Hugging Face Runtime

Heavy Python setup is explicit and does not run during Composer install:

```bash
php artisan dataforge-ai:install-python
php artisan dataforge-ai:model:install your-username/dataforge-mapper
php artisan dataforge-ai:serve-python
php artisan dataforge-ai:model:test
```

Use `DATAFORGE_HF_MODE=cli` for local development without a persistent server. Use `http` mode for production so the Python process loads the model once and keeps it in memory.

## Google Sheets Mapping Example

```php
use Skinny\DataForgeAI\Facades\DataForge;

$preview = DataForge::source('google_sheets')
    ->spreadsheet($spreadsheetId)
    ->range('Customers!A1:Z50')
    ->preview();

$mapping = DataForge::mapper()
    ->from($preview)
    ->toSchema([
        'name' => 'required|string',
        'email' => 'nullable|email',
        'phone' => 'nullable|string',
        'province' => 'nullable|string',
        'monthly_revenue' => 'nullable|numeric',
    ])
    ->using('ollama')
    ->suggest();
```

## Run a Pipeline

```php
DataForge::pipeline('customer-import')
    ->source('google_sheets', [
        'spreadsheet_id' => $spreadsheetId,
        'range' => 'Customers!A1:Z',
    ])
    ->mapTo([
        'name' => 'required|string',
        'email' => 'nullable|email',
        'phone' => 'nullable|string',
        'province' => 'nullable|string',
        'monthly_revenue' => 'nullable|numeric',
    ])
    ->usingAI('openai')
    ->transform([
        'phone' => 'normalize_phone',
        'monthly_revenue' => 'currency_to_decimal',
    ])
    ->saveToModel(App\Models\Customer::class)
    ->run();
```

## Extract From A Public URL

```php
use Skinny\DataForgeAI\Facades\DataForge;

$records = DataForge::extract()
    ->fromUrl('https://example.com/products')
    ->schema([
        'name' => 'required|string',
        'price' => 'nullable|numeric',
        'description' => 'nullable|string',
        'image_url' => 'nullable|url',
    ])
    ->withPolicy([
        'respect_robots_txt' => true,
        'max_pages' => 1,
        'delay_seconds' => 3,
    ])
    ->using('huggingface-agent')
    ->run();
```

## Agent Workflow

```php
$result = DataForge::agent()
    ->task('Extract companies from this page and map them to my CRM schema.')
    ->url('https://example.com/business-directory')
    ->schema([
        'company_name' => 'required|string',
        'phone' => 'nullable|string',
        'email' => 'nullable|email',
        'website' => 'nullable|url',
    ])
    ->using('huggingface-agent')
    ->run();
```

## MCP Tools

Enable MCP endpoints explicitly:

```dotenv
DATAFORGE_MCP_ENABLED=true
```

Then use local MCP-style tools:

```php
$result = DataForge::mcp()
    ->tool('dataforge.extract_url')
    ->call([
        'url' => 'https://example.com/directory',
        'schema' => ['name' => 'string', 'phone' => 'string'],
    ]);
```

HTTP endpoints:

- `GET /dataforge/mcp/tools`
- `POST /dataforge/mcp/call`

## Human-Approved Self Training

The package stores approved examples in `dataforge_training_examples`, exports JSONL, and tracks model versions:

```bash
php artisan dataforge-ai:training:export --task=mapping
php artisan dataforge-ai:model:train --dataset=storage/dataforge-ai/training/mappings.jsonl
php artisan dataforge-ai:model:evaluate --model=storage/dataforge-ai/models/dataforge-mapper-custom
php artisan dataforge-ai:model:promote storage/dataforge-ai/models/dataforge-mapper-custom
```

Training never runs automatically during package install.

## Test Providers

```bash
php artisan dataforge-ai:test ollama
php artisan dataforge-ai:test openai
php artisan dataforge-ai:test gemini
php artisan dataforge-ai:test huggingface-local
```

## Driver Contracts

AI providers implement `Skinny\DataForgeAI\Contracts\AIProvider`.
Data connectors implement `Skinny\DataForgeAI\Contracts\DataConnector`.
Transformers implement `Skinny\DataForgeAI\Contracts\DataTransformer`.

That keeps Ollama, OpenAI, Gemini, Hugging Face, Google Sheets, CSV, database, API, web extraction, MCP, and training integrations replaceable.
