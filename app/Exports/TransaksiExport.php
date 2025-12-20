<?php

namespace App\Exports;

use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Request $request;

    public function __construct($request)
    {
        // biar aman kalau yang dikirim bukan Request asli
        $this->request = $request instanceof Request ? $request : request();
    }

    public function collection()
    {
        $query = Transaksi::query()->with('user');

        // Filter status
        if ($this->request->filled('status')) {
            $query->where('status', $this->request->string('status')->toString());
        }

        // Filter tanggal_booking
        $tanggalDari = $this->request->input('tanggal_dari');
        $tanggalSampai = $this->request->input('tanggal_sampai');

        if ($tanggalDari && $tanggalSampai) {
            // kalau kebalik, swap
            if ($tanggalDari > $tanggalSampai) {
                [$tanggalDari, $tanggalSampai] = [$tanggalSampai, $tanggalDari];
            }

            $query->whereBetween('tanggal_booking', [$tanggalDari, $tanggalSampai]);
        }

        return $query->orderBy('tanggal_booking', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Invoice',
            'Tanggal Booking',
            'Nama Customer',
            'Total Harga',
            'Status',
        ];
    }

    public function map($t): array
    {
        $tgl = $t->tanggal_booking
            ? Carbon::parse($t->tanggal_booking)->format('d/m/Y')
            : '-';

        return [
            $t->kode_invoice,
            $tgl,
            $t->user->nama ?? '-',
            // Excel lebih enak kalau angka mentah, nanti bisa diformat di Excel
            (float) $t->total_harga,
            ucfirst($t->status),
        ];
    }
}
