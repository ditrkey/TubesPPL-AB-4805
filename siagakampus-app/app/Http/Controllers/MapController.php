<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(): View
    {
        return view('map');
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'reports' => Report::latest()->get(['id', 'title', 'status', 'location', 'latitude', 'longitude']),
            'zones' => Zone::latest()->get(['id', 'name', 'risk_level', 'boundary']),
        ]);
    }
}
