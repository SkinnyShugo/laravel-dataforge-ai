<?php

use Skinny\DataForgeAI\Facades\DataForge;

$spreadsheetId = 'your-google-sheet-id';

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

$result = DataForge::pipeline('customer-import')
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
    ->usingAI('ollama')
    ->transform([
        'phone' => 'normalize_phone',
        'monthly_revenue' => 'currency_to_decimal',
    ])
    ->saveToModel(App\Models\Customer::class)
    ->run();
