<?php

namespace Skinny\DataForgeAI\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Skinny\DataForgeAI\Models\DataProduct;

class DataProductRecordsController extends Controller
{
    public function __invoke(string $slug): JsonResponse
    {
        $product = DataProduct::query()
            ->where('slug', $slug)
            ->where('endpoint_enabled', true)
            ->firstOrFail();

        $table = $product->metadata['table'] ?? null;

        abort_unless(is_string($table) && $table !== '', 422, 'Data product metadata must define a table.');

        return response()->json([
            'data' => DB::table($table)->paginate((int) request('per_page', 50)),
        ]);
    }
}
