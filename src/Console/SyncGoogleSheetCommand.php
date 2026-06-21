<?php

namespace Skinny\DataForgeAI\Console;

use Illuminate\Console\Command;
use Skinny\DataForgeAI\DataForgeManager;

class SyncGoogleSheetCommand extends Command
{
    protected $signature = 'dataforge-ai:sync-google-sheet
        {spreadsheet_id : Google spreadsheet ID}
        {range : A1 notation range, for example Sheet1!A1:Z}
        {table : Destination database table}
        {--provider= : AI provider for mapping}
        {--schema=* : Target field validation rule, for example name:string|required}';

    protected $description = 'Profile, map, validate, and import a Google Sheet into a database table.';

    public function handle(DataForgeManager $manager): int
    {
        $schema = collect($this->option('schema'))
            ->mapWithKeys(function (string $definition) {
                [$field, $rules] = array_pad(explode(':', $definition, 2), 2, 'nullable');

                return [$field => $rules];
            })
            ->all();

        if ($schema === []) {
            $this->components->error('Provide at least one --schema field:rules option.');

            return self::FAILURE;
        }

        $result = $manager->pipeline('google-sheet-sync')
            ->source('google_sheets', [
                'spreadsheet_id' => $this->argument('spreadsheet_id'),
                'range' => $this->argument('range'),
            ])
            ->mapTo($schema)
            ->usingAI($this->option('provider'))
            ->saveTo($this->argument('table'))
            ->run();

        $this->table(['Metric', 'Value'], [
            ['Rows read', $result['rows_read']],
            ['Rows valid', $result['rows_valid']],
            ['Rows failed', $result['rows_failed']],
        ]);

        return self::SUCCESS;
    }
}
