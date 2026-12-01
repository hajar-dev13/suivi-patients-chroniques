<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard)
    {
    }

    // GET /api/dashboard
    public function index(Request $request)
    {
        return response()->json($this->dashboard->statistiques($request->user()));
    }
}