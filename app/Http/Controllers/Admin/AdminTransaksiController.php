<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

// PDF & Excel
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;
use Illuminate\Support\Facades\DB;

class AdminTransaksiController extends Controller
{
    private function baseQuery(Request $request)
    {
        $query = Transaksi::with('user', 'detail.servis');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_booking', [
                $request->tanggal_dari,
                $request->tanggal_sampai,
            ]);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $transaksi = $this->baseQuery($request)
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = $request->q;

                $q->where(function ($qq) use ($keyword) {
                    $qq->where('kode_invoice', 'like', "%{$keyword}%")
                        ->orWhereHas('user', function ($u) use ($keyword) {
                            $u->where('nama', 'like', "%{$keyword}%")
                              ->orWhere('no_hp', 'like', "%{$keyword}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('transaksi', 'request'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('user', 'detail.servis')->findOrFail($id);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,konfirmasi,selesai,batal',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->status = $request->status;
        $transaksi->save();

        return back()->with('success', 'Status transaksi berhasil diupdate.');
    }

    // ✅ NEW: Hapus transaksi
    public function destroy($id)
    {
        $transaksi = Transaksi::with('detail')->findOrFail($id);

        try {
            DB::transaction(function () use ($transaksi) {
                // hapus detail dulu (kalau FK tidak cascade)
                if (method_exists($transaksi, 'detail')) {
                    $transaksi->detail()->delete();
                }

                $transaksi->delete();
            });

            return back()->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus transaksi. Pastikan tidak ada relasi yang mengunci data.');
        }
    }

    public function exportPdf(Request $request)
    {
        $transaksi = $this->baseQuery($request)->orderBy('tanggal_booking', 'desc')->get();

        $pdf = Pdf::loadView('admin.transaksi.pdf', [
            'transaksi' => $transaksi,
            'request'   => $request,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-transaksi.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new TransaksiExport($request), 'laporan-transaksi.xlsx');
    }
}
