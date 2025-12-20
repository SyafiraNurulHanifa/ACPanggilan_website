<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        /**
         * Catatan:
         * - Untuk dashboard operasional, lebih cocok pakai tanggal_booking
         *   karena itu tanggal layanan dikerjakan.
         * - Laporan kamu juga sudah pakai tanggal_booking, jadi biar konsisten.
         * - Tetap gunakan created_at hanya jika kamu memang ingin "transaksi dibuat hari ini".
         */

        $today = now()->toDateString();

        // ✅ Pendapatan hari ini berdasarkan tanggal_booking
        $pendapatanHariIni = Transaksi::whereDate('tanggal_booking', $today)
            ->where('status', '!=', 'batal')
            ->sum('total_harga');

        // ✅ Kartu ringkas
        $pesananPending = Transaksi::where('status', 'pending')->count();
        $sedangDiproses = Transaksi::where('status', 'konfirmasi')->count();

        // ✅ Transaksi bulan ini berdasarkan tanggal_booking
        $transaksiBulanIni = Transaksi::whereYear('tanggal_booking', now()->year)
            ->whereMonth('tanggal_booking', now()->month)
            ->count();

        // ✅ Tabel: pesanan menunggu konfirmasi (pending) terbaru
        // Prioritaskan pending yang booking-nya paling dekat, lalu yang terbaru dibuat
        $pesananMenunggu = Transaksi::with('user')
            ->where('status', 'pending')
            ->orderBy('tanggal_booking', 'asc')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Jika tidak ada pending sama sekali, tampilkan 10 transaksi terbaru (biar tabel tidak kosong)
        if ($pesananMenunggu->isEmpty()) {
            $pesananMenunggu = Transaksi::with('user')
                ->latest('created_at')
                ->take(10)
                ->get();
        }

        // (Opsional) kalau view kamu belum butuh, ini aman ditambahkan kapan saja:
        // $transaksiHariIni = Transaksi::whereDate('tanggal_booking', $today)->count();
        // $selesaiHariIni = Transaksi::whereDate('tanggal_booking', $today)->where('status','selesai')->count();
        // $batalHariIni = Transaksi::whereDate('tanggal_booking', $today)->where('status','batal')->count();

        return view('admin.dashboard', compact(
            'pendapatanHariIni',
            'pesananPending',
            'sedangDiproses',
            'transaksiBulanIni',
            'pesananMenunggu'
        ));
    }
}
