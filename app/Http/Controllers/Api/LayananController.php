<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    /**
     * GET /api/layanan
     * Tampilkan semua layanan (default: hanya yang aktif).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Layanan::orderBy('urutan');

        if (!$request->has('all')) {
            $query->where('is_active', true);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
        ]);
    }

    /**
     * POST /api/layanan
     * Buat layanan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_layanan'    => 'required|string|max:255',
            'ikon'            => 'nullable|string|max:255',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi'       => 'nullable|string',
            'fitur_layanan'   => 'nullable|array',
            'fitur_layanan.*' => 'string',
            'is_active'       => 'boolean',
            'urutan'          => 'integer',
        ]);

        $validated['slug'] = Str::slug($validated['nama_layanan']);

        // Pastikan slug unik
        $count = Layanan::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] .= '-' . ($count + 1);
        }

        $layanan = Layanan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil ditambahkan.',
            'data'    => $layanan,
        ], 201);
    }

    /**
     * GET /api/layanan/{id}
     * Tampilkan detail layanan.
     */
    public function show(string $id): JsonResponse
    {
        $layanan = Layanan::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $layanan,
        ]);
    }

    /**
     * PUT /api/layanan/{id}
     * Update layanan.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $layanan = Layanan::findOrFail($id);

        $validated = $request->validate([
            'nama_layanan'    => 'sometimes|required|string|max:255',
            'ikon'            => 'nullable|string|max:255',
            'deskripsi_singkat' => 'nullable|string|max:255',
            'deskripsi'       => 'nullable|string',
            'fitur_layanan'   => 'nullable|array',
            'fitur_layanan.*' => 'string',
            'is_active'       => 'boolean',
            'urutan'          => 'integer',
        ]);

        if (isset($validated['nama_layanan']) && $validated['nama_layanan'] !== $layanan->nama_layanan) {
            $slug = Str::slug($validated['nama_layanan']);
            $count = Layanan::where('slug', $slug)->where('id', '!=', $id)->count();
            $validated['slug'] = $count > 0 ? $slug . '-' . ($count + 1) : $slug;
        }

        $layanan->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil diperbarui.',
            'data'    => $layanan,
        ]);
    }

    /**
     * DELETE /api/layanan/{id}
     * Hapus layanan.
     */
    public function destroy(string $id): JsonResponse
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil dihapus.',
        ]);
    }
}
