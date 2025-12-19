<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; }
    </style>
</head>
<body>
<h3>Laporan Transaksi ACPanggilan</h3>
<p>
    Status: {{ $request->status ?: 'Semua' }} <br>
    Periode:
    @if($request->tanggal_dari && $request->tanggal_sampai)
        {{ $request->tanggal_dari }} s/d {{ $request->tanggal_sampai }}
    @else
        Semua
    @endif
</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @php $no=1; @endphp
    @foreach($transaksi as $t)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $t->kode_invoice }}</td>
            <td>{{ $t->tanggal_booking }}</td>
            <td>{{ $t->user->nama ?? '-' }}</td>
            <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
            <td>{{ ucfirst($t->status) }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
