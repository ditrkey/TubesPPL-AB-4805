<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Inventory;
use App\Models\ParkingZone;
use App\Models\Report;
use App\Models\SosAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil data spasial koordinat (ST_AsGeoJSON) untuk Leaflet.js
        $zones = DB::table('zones')
            ->whereNull('deleted_at')
            ->select('id', 'name', 'description', 'risk_level', DB::raw('ST_AsGeoJSON(boundary) as geojson'))
            ->get();

        $parkingZones = ParkingZone::all();

        $reports = DB::table('reports')
            ->join('users', 'reports.user_id', '=', 'users.id')
            ->whereNull('reports.deleted_at')
            ->select('reports.*', 'users.name as reporter_name', DB::raw('ST_AsGeoJSON(reports.location) as geojson'))
            ->orderByDesc('reports.created_at')
            ->get();

        // Ambil Cuaca Real-Time Telkom University (-6.9733, 107.6303) via Open-Meteo
        $weather = cache()->remember('telu_weather', 900, function () {
            try {
                $res = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => -6.9733,
                    'longitude' => 107.6303,
                    'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
                    'timezone' => 'Asia/Jakarta'
                ]);
                if ($res->successful()) {
                    return $res->json()['current'];
                }
            } catch (\Exception $e) {
                // Fallback jika API eksternal timeout
            }
            return ['temperature_2m' => 26, 'relative_humidity_2m' => 85, 'wind_speed_10m' => 10, 'weather_code' => 61];
        });

        // Jika Role Admin atau Superadmin -> Tampilkan Web Management Portal
        if ($user->hasAnyRole(['admin', 'superadmin'])) {
            $stats = [
                'active_reports' => Report::whereIn('status', ['pending', 'verified', 'handling'])->count(),
                'pending_reports' => Report::where('status', 'pending')->count(),
                'open_sos' => SosAlert::whereIn('status', ['active', 'dispatched'])->count(),
                'equipment_stock' => Inventory::where('condition_status', 'baik')->sum('quantity'),
            ];
            $sosAlerts = SosAlert::with('user')->orderByDesc('created_at')->get();

            return view('admin.dashboard', compact('stats', 'reports', 'sosAlerts', 'zones', 'parkingZones', 'weather'));
        }

        // Jika Role Warga Tel-U -> Tampilkan Dashboard Warga
        $articles = Article::latest()->take(3)->get();
        return view('warga.dashboard', compact('zones', 'parkingZones', 'reports', 'weather', 'articles'));
    }
}