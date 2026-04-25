<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        $layanan = Layanan::orderBy('urutan')->get();

        return view('admin.layanan.index', compact('layanan'));
    }

    public function create(): View
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:150'],
            'ikon' => ['nullable', 'string', 'max:100'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'fitur_layanan' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $slugBase = Str::slug($validated['nama_layanan']);
        $slug = $slugBase;
        $counter = 2;
        while (Layanan::where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.$counter;
            $counter++;
        }

        $fitur = collect(explode("\n", (string) ($validated['fitur_layanan'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        Layanan::create([
            'nama_layanan' => $validated['nama_layanan'],
            'slug' => $slug,
            'ikon' => $validated['ikon'] ?? null,
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'fitur_layanan' => $fitur,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'urutan' => $validated['urutan'] ?? ((int) Layanan::max('urutan') + 1),
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:150'],
            'ikon' => ['nullable', 'string', 'max:100'],
            'deskripsi_singkat' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'fitur_layanan' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $fitur = collect(explode("\n", (string) ($validated['fitur_layanan'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        $layanan->update([
            'nama_layanan' => $validated['nama_layanan'],
            'ikon' => $validated['ikon'] ?? null,
            'deskripsi_singkat' => $validated['deskripsi_singkat'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'fitur_layanan' => $fitur,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'urutan' => $validated['urutan'] ?? $layanan->urutan,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
