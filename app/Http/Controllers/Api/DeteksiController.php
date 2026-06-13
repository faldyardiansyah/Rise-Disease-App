<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Deteksi;
use App\Models\Penyakit;

class DeteksiController extends Controller
{
    public function detect(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        $image = $request->file('image');

        // Kirim gambar ke Flask API
        $response = Http::attach(
            'image',
            file_get_contents($image->getRealPath()),
            $image->getClientOriginalName()
        )->post('http://127.0.0.1:5000/predict');

        if ($response->failed()) {
            return response()->json([
                'status' => 'error',
                'pesan' => 'Gagal menghubungi AI server'
            ], 500);
        }

        $hasil = $response->json();

        // Simpan hasil ke database
        if (!empty($hasil['deteksi'])) {
            $deteksiTeratas = $hasil['deteksi'][0];

            $penyakit = Penyakit::where('nama_inggris', $deteksiTeratas['penyakit'])->first();

            Deteksi::create([
                'foto' => $image->store('deteksi', 'public'),
                'hasil_deteksi' => $deteksiTeratas['penyakit'],
                'confidence' => $deteksiTeratas['confidence'],
                'penyakit_id' => $penyakit?->id
            ]);
        }

        return response()->json($hasil);
    }
}