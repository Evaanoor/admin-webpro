<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    /**
     * GET /api/kontak (untuk admin)
     * Tampilkan semua pesan masuk, terbaru duluan.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Kontak::orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $perPage = $request->get('per_page', 15);
        $data = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $data->items(),
            'meta'    => [
                'current_page' => $data->currentPage(),
                'last_page'    => $data->lastPage(),
                'per_page'     => $data->perPage(),
                'total'        => $data->total(),
            ],
        ]);
    }

    /**
     * POST /api/kontak (dari user/pengunjung)
     * Kirim pesan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_pengirim'  => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'nomor_whatsapp' => 'nullable|string|max:20',
            'pesan'          => 'required|string|max:2000',
        ]);

        $validated['status'] = 'unread';

        $kontak = Kontak::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.',
            'data'    => $kontak,
        ], 201);
    }

    /**
     * GET /api/kontak/{id}
     */
    public function show(string $id): JsonResponse
    {
        $kontak = Kontak::findOrFail($id);

        // Auto mark as read
        if ($kontak->status === 'unread') {
            $kontak->update(['status' => 'read']);
        }

        return response()->json([
            'success' => true,
            'data'    => $kontak,
        ]);
    }

    /**
     * PATCH /api/kontak/{id}/status
     * Update status pesan (read / replied).
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $kontak = Kontak::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:unread,read,replied',
        ]);

        $kontak->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status pesan diperbarui.',
            'data'    => $kontak,
        ]);
    }

    /**
     * DELETE /api/kontak/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dihapus.',
        ]);
    }

    /**
     * GET /api/kontak/statistik
     * Statistik pesan masuk.
     */
    public function statistik(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'total'    => Kontak::count(),
                'unread'   => Kontak::where('status', 'unread')->count(),
                'read'     => Kontak::where('status', 'read')->count(),
                'replied'  => Kontak::where('status', 'replied')->count(),
            ],
        ]);
    }
}
