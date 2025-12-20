<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        .title { font-size: 16px; font-weight: 700; margin: 0 0 6px 0; }
        .meta { margin: 0 0 10px 0; font-size: 12px; }
        .meta div { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 7px 6px; vertical-align: top; }
        th { background: #f2f2f2; font-weight: 700; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer-total { margin-top: 10px; text-align: right; font-weight: 700; }
        .muted { color: #444; }
    </style>
</head>
<body>

@php
    // normalisasi tanggal (kalau kebalik -> swap)
    $status = $request->status ?: 'Semua';

    $dari = $request->tanggal_dari;
    $sampai = $request->tanggal_sampai;

    if ($dari && $sampai && $dari > $sampai) {
        [$dari, $sampai] = [$sampai, $dari];
    }

    $periode = ($dari && $sampai) ? ($dari.' s/d '.$sampai) : 'Semua';

    $totalPendapatan = $transaksi->sum('total_harga');
@endphp

<p class="title">Laporan Transaksi ACPanggilan</p>
<div class="meta muted">
    <div><b>Status:</b> {{ $status }}</div>
    <div><b>Periode:</b> {{ $periode }}</div>
    <div><b>Jumlah Data:</b> {{ $transaksi->count() }}</div>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 35px;" class="text-center">No</th>
            <th style="width: 120px;">Kode</th>
            <th style="width: 95px;">Tanggal</th>
            <th>Customer</th>
            <th style="width: 110px;" class="text-right">Total</th>
            <th style="width: 90px;" class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($transaksi as $i => $t)
        <tr>
            <td class="text-center">{{ $i + 1 }}</td>
            <td>{{ $t->kode_invoice }}</td>
            <td>
                {{ $t->tanggal_booking ? \Carbon\Carbon::parse($t->tanggal_booking)->format('d/m/Y') : '-' }}
            </td>
            <td>{{ $t->user->nama ?? '-' }}</td>
            <td class="text-right">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
            <td class="text-center">{{ ucfirst($t->status) }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Tidak ada data transaksi.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="footer-total">
    Total Pendapatan: Rp {{ number_format($totalPendapatan,0,',','.') }}
</div>

</body>
</html>
