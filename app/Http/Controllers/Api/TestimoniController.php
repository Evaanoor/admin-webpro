<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    /**
     * GET /api/testimoni
     */
    public function index(Request $request): JsonResponse
    {
        $query = Testimoni::orderBy('urutan');

        if (!$request->has('all')) {
            $query->where('is_active', true);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
        ]);
    }

    /**
     * POST /api/testimoni
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_klien'          => 'required|string|max:255',
            'jabatan_perusahaan'  => 'nullable|string|max:255',
            'foto_klien'          => 'nullable|string|max:255',
            'rating'              => 'required|integer|min:1|max:5',
            'isi_testimoni'       => 'required|string',
            'is_active'           => 'boolean',
            'urutan'              => 'integer',
        ]);

        $testimoni = Testimoni::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Testimoni berhasil ditambahkan.',
            'data'    => $testimoni,
        ], 201);
    }

    /**
     * GET /api/testimoni/{id}
     */
    public function show(string $id): JsonResponse
    {
        $testimoni = Testimoni::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $testimoni,
        ]);
    }

    /**
     * PUT /api/testimoni/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $testimoni = Testimoni::findOrFail($id);

        $validated = $request->validate([
            'nama_klien'          => 'sometimes|required|string|max:255',
            'jabatan_perusahaan'  => 'nullable|string|max:255',
            'foto_klien'          => 'nullable|string|max:255',
            'rating'              => 'sometimes|required|integer|min:1|max:5',
            'isi_testimoni'       => 'sometimes|required|string',
            'is_active'           => 'boolean',
            'urutan'              => 'integer',
        ]);

        $testimoni->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Testimoni berhasil diperbarui.',
            'data'    => $testimoni,
        ]);
    }

    /**
     * DELETE /api/testimoni/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $testimoni = Testimoni::findOrFail($id);
        $testimoni->delete();

        return response()->json([
            'success' => true,
            'message' => 'Testimoni berhasil dihapus.',
        ]);
    }
}
