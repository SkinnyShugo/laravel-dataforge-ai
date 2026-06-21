<?php

namespace Skinny\DataForgeAI\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Skinny\DataForgeAI\DataForgeManager;

class SyncGoogleSheetJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public string $spreadsheetId, public string $range, public string $table, public array $schema, public ?string $provider = null)
    {
        $this->onQueue('dataforge-ai');
    }

    public function handle(DataForgeManager $manager): array
    {
        return $manager->pipeline('google-sheet-sync')
            ->source('google_sheets', ['spreadsheet_id' => $this->spreadsheetId, 'range' => $this->range])
            ->mapTo($this->schema)
            ->usingAI($this->provider)
            ->saveTo($this->table)
            ->run();
    }
}
