<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\StokBenih;
use App\Models\TargetStok;
use Illuminate\Http\Request;

class PetugasMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $provinsiId = $user->provinsi_id;
        $tahun = $request->get('tahun', date('Y'));

        // Ambil target yang ditetapkan Admin Pusat khusus untuk provinsi petugas ini
        $targets = TargetStok::with(['benih'])
            ->where('provinsi_id', $provinsiId)
            ->where('tahun', $tahun)
            ->orderBy('kelas_benih')
            ->get();

        // Ambil daftar stok benih di provinsi ini yang KOSONG (0) atau MENIPIS (<= 1 Ton)
        $stokKritis = StokBenih::with(['wilayah', 'benih'])
            ->where('provinsi_id', $provinsiId)
            ->where('jumlah_stok_kg', '<=', 1)
            ->orderBy('jumlah_stok_kg', 'asc')
            ->get();

        return view('petugas.monitoring.index', compact('targets', 'stokKritis', 'tahun'));
    }
}