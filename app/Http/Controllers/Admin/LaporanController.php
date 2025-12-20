<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Halaman Laporan:
     * - Filter tanggal (tanggal_dari, tanggal_sampai)
     * - Cards ringkasan
     * - Rekap pendapatan per tanggal_booking
     *
     * NOTE:
     * - Export PDF/Excel tetap memakai route admin.transaksi.export.*
     * - Tombol export di halaman laporan tinggal pakai request()->query()
     */
    public function index(Request $request)
    {
        // ✅ Samakan param dengan filter/export yang umum dipakai di admin transaksi
        $tanggalDari = $request->input('tanggal_dari');
        $tanggalSampai = $request->input('tanggal_sampai');

        // Default: 7 hari terakhir (berdasarkan tanggal_booking)
        if (!$tanggalDari || !$tanggalSampai) {
            $tanggalSampai = now()->toDateString();
            $tanggalDari = now()->subDays(6)->toDateString();
        }

        // Cards ringkasan (sesuai desain laporan)
        $pendapatanHariIni = Transaksi::whereDate('tanggal_booking', now()->toDateString())
            ->where('status', '!=', 'batal')
            ->sum('total_harga');

        $sedangDiproses = Transaksi::where('status', 'konfirmasi')->count();

        $transaksiBulanIni = Transaksi::whereYear('tanggal_booking', now()->year)
            ->whereMonth('tanggal_booking', now()->month)
            ->count();

        // Base query untuk rekap (exclude batal)
        $base = Transaksi::query()
            ->whereBetween('tanggal_booking', [$tanggalDari, $tanggalSampai])
            ->where('status', '!=', 'batal');

        // Rekap pendapatan per hari (tanggal_booking)
        $rekap = (clone $base)
            ->selectRaw('tanggal_booking as tanggal, COUNT(*) as jumlah_transaksi, SUM(total_harga) as total_pesanan')
            ->groupBy('tanggal_booking')
            ->orderBy('tanggal_booking', 'desc')
            ->get();

        $totalTransaksi = $rekap->sum('jumlah_transaksi');
        $totalPendapatan = $rekap->sum('total_pesanan');

        return view('admin.laporan.index', compact(
            'tanggalDari',
            'tanggalSampai',
            'pendapatanHariIni',
            'sedangDiproses',
            'transaksiBulanIni',
            'rekap',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }
}
