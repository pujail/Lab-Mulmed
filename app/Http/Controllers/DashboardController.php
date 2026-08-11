<?php
namespace App\Http\Controllers;
use App\Models\DataCetak;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $totalHariIni  = DataCetak::whereDate('tanggal_cetak', $today)->count();
        $totalSelesai  = DataCetak::whereDate('tanggal_cetak', $today)->where('status', 'selesai')->count();
        $totalAntrian  = DataCetak::where('status', 'antrian')->count();
        $totalPengguna = User::count();
        $dataTerbaru   = DataCetak::with('user')->orderByDesc('tanggal_cetak')->orderByDesc('created_at')->limit(8)->get();

        // Grafik 7 hari terakhir
        $mingguan = DataCetak::select(
                DB::raw('DATE(tanggal_cetak) as tanggal'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('tanggal_cetak', [now()->subDays(6), now()])
            ->groupBy('tanggal')->orderBy('tanggal')->get()->keyBy('tanggal');

        $grafikData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $grafikData[] = ['label' => now()->subDays($i)->format('D'), 'total' => $mingguan[$d]->total ?? 0];
        }
        $distribusiJenis = DataCetak::select('jenis_cetak', DB::raw('COUNT(*) as total'))->groupBy('jenis_cetak')->get();

        return view('dashboard.index', compact(
            'totalHariIni', 'totalSelesai', 'totalAntrian', 'totalPengguna',
            'dataTerbaru', 'grafikData', 'distribusiJenis'
        ));
    }
}