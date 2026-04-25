<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HargaController extends Controller
{
    /**
     * GET /api/harga
     */
    public function index(Request $request): JsonResponse
    {
        $query = Harga::orderBy('urutan');

        if (!$request->has('all')) {
            $query->where('is_active', true);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
        ]);
    }

    /**
     * POST /api/harga
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_paket'        => 'required|string|max:255',
            'deskripsi'         => 'nullable|string|max:255',
            'harga'             => 'required|integer|min:0',
            'durasi_pengerjaan' => 'nullable|string|max:100',
            'jumlah_revisi'     => 'integer|min:0',
            'fitur_detail'      => 'nullable|array',
            'fitur_detail.*'    => 'string',
            'is_populer'        => 'boolean',
            'is_active'         => 'boolean',
            'urutan'            => 'integer',
        ]);

        $validated['slug'] = Str::slug($validated['nama_paket']);
        $count = Harga::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] .= '-' . ($count + 1);
        }

        $harga = Harga::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Paket harga berhasil ditambahkan.',
            'data'    => $harga,
        ], 201);
    }

    /**
     * GET /api/harga/{id}
     */
    public function show(string $id): JsonResponse
    {
        $harga = Harga::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $harga,
        ]);
    }

    /**
     * PUT /api/harga/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $harga = Harga::findOrFail($id);

        $validated = $request->validate([
            'nama_paket'        => 'sometimes|required|string|max:255',
            'deskripsi'         => 'nullable|string|max:255',
            'harga'             => 'sometimes|required|integer|min:0',
            'durasi_pengerjaan' => 'nullable|string|max:100',
            'jumlah_revisi'     => 'integer|min:0',
            'fitur_detail'      => 'nullable|array',
            'fitur_detail.*'    => 'string',
            'is_populer'        => 'boolean',
            'is_active'         => 'boolean',
            'urutan'            => 'integer',
        ]);

        if (isset($validated['nama_paket']) && $validated['nama_paket'] !== $harga->nama_paket) {
            $slug = Str::slug($validated['nama_paket']);
            $count = Harga::where('slug', $slug)->where('id', '!=', $id)->count();
            $validated['slug'] = $count > 0 ? $slug . '-' . ($count + 1) : $slug;
        }

        $harga->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Paket harga berhasil diperbarui.',
            'data'    => $harga,
        ]);
    }

    /**
     * DELETE /api/harga/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $harga = Harga::findOrFail($id);
        $harga->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket harga berhasil dihapus.',
        ]);
    }
}
