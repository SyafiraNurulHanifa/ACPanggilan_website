<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Transaksi::with('user');

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        if ($this->request->filled('tanggal_dari') && $this->request->filled('tanggal_sampai')) {
            $query->whereBetween('tanggal_booking', [
                $this->request->tanggal_dari,
                $this->request->tanggal_sampai,
            ]);
        }

        return $query->orderBy('tanggal_booking', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Kode Invoice', 'Tanggal Booking', 'Nama Customer', 'Total Harga', 'Status'];
    }

    public function map($t): array
    {
        return [
            $t->kode_invoice,
            $t->tanggal_booking,
            $t->user->nama ?? '-',
            $t->total_harga,
            $t->status,
        ];
    }
}
