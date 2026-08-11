<?php
namespace App\Http\Controllers;
use App\Models\DataCetak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari   = $request->get('dari',   now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());
        $data = DataCetak::with('user')->whereBetween('tanggal_cetak', [$dari, $sampai])
                    ->orderByDesc('tanggal_cetak')->paginate(15)->withQueryString();
        $summary = DataCetak::whereBetween('tanggal_cetak', [$dari, $sampai])->select(
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(jumlah_lembar*jumlah_eksemplar) as total_lembar'),
            DB::raw("SUM(CASE WHEN status='selesai' THEN 1 ELSE 0 END) as total_selesai"),
            DB::raw("SUM(CASE WHEN mode_warna='warna' THEN 1 ELSE 0 END) as total_warna"),
            DB::raw("SUM(CASE WHEN mode_warna='hitam_putih' THEN 1 ELSE 0 END) as total_bw")
        )->first();
        $perJenis  = DataCetak::whereBetween('tanggal_cetak', [$dari, $sampai])->select('jenis_cetak', DB::raw('COUNT(*) as total'))->groupBy('jenis_cetak')->get();
        $perStatus = DataCetak::whereBetween('tanggal_cetak', [$dari, $sampai])->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->get();
        return view('laporan.index', compact('data', 'summary', 'perJenis', 'perStatus', 'dari', 'sampai'));
    }

    public function export(Request $request)
    {
        $dari   = $request->get('dari',   now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());
        $data   = DataCetak::with('user')->whereBetween('tanggal_cetak', [$dari, $sampai])->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=laporan-{$dari}-sd-{$sampai}.csv"];
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['No','Kode','Tanggal','Dokumen','Pemohon','Jenis','Ukuran','Warna','Lembar','Eksp.','Total','Status'], ';');
            foreach ($data as $i => $r)
                fputcsv($file, [$i+1,$r->kode_cetak,$r->tanggal_cetak->format('d/m/Y'),$r->nama_dokumen,$r->nama_pemohon,$r->jenis_cetak,$r->ukuran_display,$r->mode_warna,$r->jumlah_lembar,$r->jumlah_eksemplar,$r->jumlah_lembar*$r->jumlah_eksemplar,$r->status_label],';');
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}