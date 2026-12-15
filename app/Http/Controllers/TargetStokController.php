<?php

namespace App\Http\Controllers;

use App\Models\Benih;
use App\Models\Provinsi;
use App\Models\TargetStok;
use Illuminate\Http\Request;

class TargetStokController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', date('Y'));

        $targets = TargetStok::with(['provinsi', 'benih'])
            ->where('tahun', $tahun)
            ->latest()
            ->get();

        $provinsis = Provinsi::orderBy('nama_provinsi')->get();
        $benihs = Benih::orderBy('nama_benih')->get();

        return view('admin.targets.index', compact('targets', 'provinsis', 'benihs', 'tahun'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provinsi_id'     => 'required|exists:provinsis,id',
            'benih_id'        => 'required|exists:benihs,id',
            'kelas_benih'     => 'required|in:FS,SS',
            'tahun'           => 'required|digits:4|integer',
            'target_produksi' => 'required|numeric|min:0',
            'target_stok'     => 'required|numeric|min:0',
        ]);

        $validated['user_id'] = auth()->id();

        TargetStok::updateOrCreate(
            [
                'provinsi_id' => $validated['provinsi_id'],
                'benih_id'    => $validated['benih_id'],
                'kelas_benih' => $validated['kelas_benih'],
                'tahun'       => $validated['tahun'],
            ],
            [
                'target_produksi' => $validated['target_produksi'],
                'target_stok'     => $validated['target_stok'],
                'user_id'         => $validated['user_id'],
            ]
        );

        return redirect()->route('targets.index', ['tahun' => $validated['tahun']])
            ->with('success', 'Target produksi dan stok benih berhasil disimpan.');
    }

    public function update(Request $request, TargetStok $target)
    {
        $validated = $request->validate([
            'target_produksi' => 'required|numeric|min:0',
            'target_stok'     => 'required|numeric|min:0',
        ]);

        $target->update($validated);

        return redirect()->route('targets.index', ['tahun' => $target->tahun])
            ->with('success', 'Data target berhasil diperbarui.');
    }

    public function destroy(TargetStok $target)
    {
        $tahun = $target->tahun;
        $target->delete();

        return redirect()->route('targets.index', ['tahun' => $tahun])
            ->with('success', 'Data target berhasil dihapus.');
    }
}