<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    /**
     * GET /api/portofolio
     * Tampilkan semua portfolio.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Portfolio::orderBy('urutan');

        if (!$request->has('all')) {
            $query->where('is_active', true);
        }

        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        return response()->json([
            'success' => true,
            'data'    => $query->get(),
        ]);
    }

    /**
     * POST /api/portofolio
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'judul_proyek'     => 'required|string|max:255',
            'kategori'         => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'gambar_thumbnail' => 'nullable|string|max:255',
            'url_link'         => 'nullable|url|max:255',
            'gradient_from'    => 'nullable|string|max:20',
            'gradient_to'      => 'nullable|string|max:20',
            'is_active'        => 'boolean',
            'urutan'           => 'integer',
        ]);

        $validated['slug'] = Str::slug($validated['judul_proyek']);
        $count = Portfolio::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] .= '-' . ($count + 1);
        }

        $portfolio = Portfolio::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio berhasil ditambahkan.',
            'data'    => $portfolio,
        ], 201);
    }

    /**
     * GET /api/portofolio/{id}
     */
    public function show(string $id): JsonResponse
    {
        $portfolio = Portfolio::findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $portfolio,
        ]);
    }

    /**
     * PUT /api/portofolio/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $portfolio = Portfolio::findOrFail($id);

        $validated = $request->validate([
            'judul_proyek'     => 'sometimes|required|string|max:255',
            'kategori'         => 'sometimes|required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'gambar_thumbnail' => 'nullable|string|max:255',
            'url_link'         => 'nullable|url|max:255',
            'gradient_from'    => 'nullable|string|max:20',
            'gradient_to'      => 'nullable|string|max:20',
            'is_active'        => 'boolean',
            'urutan'           => 'integer',
        ]);

        if (isset($validated['judul_proyek']) && $validated['judul_proyek'] !== $portfolio->judul_proyek) {
            $slug = Str::slug($validated['judul_proyek']);
            $count = Portfolio::where('slug', $slug)->where('id', '!=', $id)->count();
            $validated['slug'] = $count > 0 ? $slug . '-' . ($count + 1) : $slug;
        }

        $portfolio->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Portfolio berhasil diperbarui.',
            'data'    => $portfolio,
        ]);
    }

    /**
     * DELETE /api/portofolio/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $portfolio = Portfolio::findOrFail($id);
        $portfolio->delete();

        return response()->json([
            'success' => true,
            'message' => 'Portfolio berhasil dihapus.',
        ]);
    }

    /**
     * GET /api/portofolio/kategori
     * Daftar kategori unik.
     */
    public function kategori(): JsonResponse
    {
        $kategori = Portfolio::where('is_active', true)
            ->distinct()
            ->pluck('kategori');

        return response()->json([
            'success' => true,
            'data'    => $kategori,
        ]);
    }
}
