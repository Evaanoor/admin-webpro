<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * GET /api/settings
     * Ambil semua setting, dikelompokkan per group.
     */
    public function index(Request $request): JsonResponse
    {
        if ($request->has('group')) {
            $data = Setting::where('group', $request->group)->get();
        } else {
            $data = Setting::all()->groupBy('group');
        }

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    /**
     * GET /api/settings/{key}
     * Ambil satu setting berdasarkan key.
     */
    public function show(string $key): JsonResponse
    {
        $setting = Setting::where('key', $key)->firstOrFail();

        return response()->json([
            'success' => true,
            'data'    => $setting,
        ]);
    }

    /**
     * PUT /api/settings
     * Bulk update settings. Body: { "settings": { "key": "value", ... } }
     */
    public function bulkUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'settings'   => 'required|array',
            'settings.*' => 'nullable|string',
        ]);

        foreach ($validated['settings'] as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil disimpan.',
        ]);
    }

    /**
     * PUT /api/settings/{key}
     * Update satu setting berdasarkan key.
     */
    public function update(Request $request, string $key): JsonResponse
    {
        $setting = Setting::where('key', $key)->firstOrFail();

        $validated = $request->validate([
            'value' => 'nullable|string',
        ]);

        $setting->update(['value' => $validated['value']]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan berhasil diperbarui.',
            'data'    => $setting,
        ]);
    }
}
