<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portfolio;
use App\Models\Testimoni;
use Illuminate\Http\JsonResponse;

class DashboardApiController extends Controller
{
    /**
     * GET /api/dashboard
     * Ringkasan statistik untuk admin dashboard.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'total_layanan'    => Layanan::where('is_active', true)->count(),
                'total_portfolio'  => Portfolio::where('is_active', true)->count(),
                'total_paket'      => Harga::where('is_active', true)->count(),
                'total_testimoni'  => Testimoni::where('is_active', true)->count(),
                'pesan' => [
                    'total'   => Kontak::count(),
                    'unread'  => Kontak::where('status', 'unread')->count(),
                    'read'    => Kontak::where('status', 'read')->count(),
                    'replied' => Kontak::where('status', 'replied')->count(),
                ],
                'pesan_terbaru' => Kontak::orderBy('created_at', 'desc')
                    ->take(5)
                    ->get(),
            ],
        ]);
    }
}
