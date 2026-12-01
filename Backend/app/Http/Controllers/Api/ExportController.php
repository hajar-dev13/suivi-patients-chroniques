<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExportRequest;
use App\Services\ExportService;

class ExportController extends Controller
{
    public function __construct(private ExportService $exports)
    {
    }

    // GET /api/export/{type}?format=excel|pdf
    public function telecharger(ExportRequest $request, string $type)
    {
        return $this->exports->exporter($type, $request->validated('format'), $request->user());
    }
}