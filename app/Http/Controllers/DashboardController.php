<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input pencarian dari form
        $search = $request->input('q');
        // Statistik dasar
        $jumlahKamera = \App\Models\Camera::count();
        $jumlahOrang = Person::count();
        $terdeteksiHariIni = Person::whereDate('waktu_terdeteksi', today())->count();

        // Data untuk grafik (7 hari terakhir)
        $dataGrafik = Person::select(
            DB::raw('DATE(waktu_terdeteksi) as tanggal'),
            DB::raw('COUNT(*) as total')
        )
            ->where('waktu_terdeteksi', '>=', now()->subDays(7))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        $labels = $dataGrafik->pluck('tanggal');
        $values = $dataGrafik->pluck('total');

        // 🔍 Logika pencarian kamera & orang
        $hasilKamera = collect(); // default kosong
        $hasilOrang = collect();

        if ($search) {
            $hasilKamera = Camera::where('nama_kamera', 'LIKE', "%{$search}%")
                ->orWhere('lokasi', 'LIKE', "%{$search}%")
                ->get();

            $hasilOrang = Person::where('nama', 'LIKE', "%{$search}%")
                ->orWhere('id', 'LIKE', "%{$search}%")
                ->get();
        }

        // ✅ kirim semua data ke view

        return view('pages.dashboard', [
            'jumlahKamera' => $jumlahKamera,
            'jumlahOrang' => $jumlahOrang,
            'terdeteksiHariIni' => $terdeteksiHariIni,
            'jumlahUnknown' => \App\Models\Person::where('nama', 'Unknown')->count(), // ✅ Tambahkan ini
            'lastPerson' => \App\Models\Person::latest('waktu_terdeteksi')->first(),   // ✅ Tambahkan ini
            'labels' => $labels,
            'values' => $values,
            'search' => $search,
            'hasilKamera' => $hasilKamera,
            'hasilOrang' => $hasilOrang,
        ]);
    }
}
