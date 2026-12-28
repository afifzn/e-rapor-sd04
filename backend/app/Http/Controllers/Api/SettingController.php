<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'data' => SchoolSetting::first(),
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pemda' => ['required', 'string', 'max:100'],
            'dinas' => ['required', 'string', 'max:150'],
            'nama_sekolah' => ['required', 'string', 'max:100'],
            'npsn' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'kodepos' => ['nullable', 'string', 'max:10'],
            'kepsek' => ['required', 'string', 'max:100'],
            'nip_kepsek' => ['required', 'string', 'max:30'],
            'tempat_rapor' => ['nullable', 'string', 'max:60'],
            'tanggal_rapor' => ['nullable', 'string', 'max:60'],
            'logo_pemda' => ['nullable', 'string', 'max:255'],
            'logo_sekolah' => ['nullable', 'string', 'max:255'],
        ]);

        $setting = SchoolSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            $setting = SchoolSetting::create($data);
        }

        return response()->json([
            'message' => 'Pengaturan identitas sekolah berhasil disimpan.',
            'data' => $setting->fresh(),
        ]);
    }
}
