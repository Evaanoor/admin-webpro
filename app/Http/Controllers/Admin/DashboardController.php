<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\Testimoni;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'layanan'    => Layanan::count(),
            'portfolio'  => Portfolio::count(),
            'harga'      => Harga::count(),
            'testimoni'  => Testimoni::count(),
            'pesan'      => Kontak::count(),
            'unread'     => Kontak::where('status', 'unread')->count(),
        ];
        $pesanTerbaru = Kontak::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'pesanTerbaru'));
    }

    public function portfolio()
    {
        $portfolio = Portfolio::orderBy('urutan')->get();
        return view('admin.portfolio.index', compact('portfolio'));
    }

    public function portfolioCreate()
    {
        return view('admin.portfolio.create');
    }

    public function harga()
    {
        $harga = Harga::orderBy('urutan')->get();
        return view('admin.harga.index', compact('harga'));
    }

    public function testimoni()
    {
        $testimoni = Testimoni::orderBy('urutan')->get();
        return view('admin.testimoni.index', compact('testimoni'));
    }

    public function pesan()
    {
        $pesan = Kontak::latest()->paginate(15);
        $statistik = [
            'total'   => Kontak::count(),
            'unread'  => Kontak::where('status', 'unread')->count(),
            'read'    => Kontak::where('status', 'read')->count(),
            'replied' => Kontak::where('status', 'replied')->count(),
        ];
        return view('admin.pesan.index', compact('pesan', 'statistik'));
    }

    public function pengaturan()
    {
        $settings = Setting::orderBy('group')->orderBy('id')->get()->groupBy('group');
        return view('admin.pengaturan.index', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
