<?php
namespace App\Http\Controllers;
use App\Models\DataCetak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataCetakController extends Controller
{
    public function index(Request $request)
    {
        $data = DataCetak::with('user')
            ->filter($request->only(['search', 'status', 'jenis']))
            ->orderByDesc('tanggal_cetak') 
            ->orderByDesc('created_at') 
            ->paginate(10)
            ->withQueryString();
            
        return view('data-cetak.index', compact('data'));
    }

    public function create() { return view('data-cetak.create'); }

    public function store(Request $request)
    {
        $v = $request->validate([
            'nama_dokumen'     => 'required|string|max:255',
            'nama_pemohon'     => 'required|string|max:255',
            'jenis_cetak'      => 'required|in:dokumen,poster,banner,foto,lainnya',
            'ukuran_kertas'    => 'required|in:A2,A3,A4,A5,F4,10R,Custom',
            'ukuran_custom'    => 'nullable|required_if:ukuran_kertas,Custom',
            'mode_warna'       => 'required|in:warna,hitam_putih',
            'jumlah_lembar'    => 'required|integer|min:1',
            'jumlah_eksemplar' => 'required|integer|min:1',
            'tanggal_cetak'    => 'required|date',
            'file_dokumen'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'keterangan'       => 'nullable|string',
        ]);
        if ($request->hasFile('file_dokumen')) {
            $v['file_dokumen'] = $request->file('file_dokumen')->store('cetak-files', 'public');
        }
        $v['user_id']    = auth()->id();
        $v['kode_cetak'] = DataCetak::generateKode();
        DataCetak::create($v);
        return redirect()->route('data-cetak.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(DataCetak $dataCetak) { return view('data-cetak.show', compact('dataCetak')); }
    public function edit(DataCetak $dataCetak) { return view('data-cetak.edit', compact('dataCetak')); }

    public function update(Request $request, DataCetak $dataCetak)
    {
        $v = $request->validate([
            'nama_dokumen'     => 'required|string|max:255',
            'nama_pemohon'     => 'required|string|max:255',
            'jenis_cetak'      => 'required|in:dokumen,poster,banner,foto,lainnya',
            'ukuran_kertas'    => 'required|in:A2,A3,A4,A5,F4,10R,Custom',
            'ukuran_custom'    => 'nullable|required_if:ukuran_kertas,Custom',
            'mode_warna'       => 'required|in:warna,hitam_putih',
            'jumlah_lembar'    => 'required|integer|min:1',
            'jumlah_eksemplar' => 'required|integer|min:1',
            'status'           => 'required|in:antrian,proses,selesai,dibatalkan',
            'tanggal_cetak'    => 'required|date',
            'file_dokumen'     => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'keterangan'       => 'nullable|string',
        ]);
        if ($request->hasFile('file_dokumen')) {
            if ($dataCetak->file_dokumen) Storage::disk('public')->delete($dataCetak->file_dokumen);
            $v['file_dokumen'] = $request->file('file_dokumen')->store('cetak-files', 'public');
        }
        $dataCetak->update($v);
        return redirect()->route('data-cetak.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(DataCetak $dataCetak)
    {
        if ($dataCetak->file_dokumen) Storage::disk('public')->delete($dataCetak->file_dokumen);
        $dataCetak->delete();
        return redirect()->route('data-cetak.index')->with('success', 'Data berhasil dihapus.');
    }
}