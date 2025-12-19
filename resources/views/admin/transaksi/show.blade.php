@extends('layouts.admin')
@section('title','Detail Transaksi')

@section('content')
<h3 class="mb-3">Detail Transaksi</h3>

<div class="card mb-3">
    <div class="card-body">
        <div class="mb-2"><strong>Kode:</strong> {{ $transaksi->kode_invoice }}</div>
        <div class="mb-2"><strong>Tanggal Booking:</strong> {{ $transaksi->tanggal_booking }}</div>
        <div class="mb-2"><strong>Customer:</strong> {{ $transaksi->user->nama ?? '-' }}</div>
        <div class="mb-2"><strong>No HP:</strong> {{ $transaksi->user->no_hp ?? '-' }}</div>
        <div class="mb-2"><strong>Alamat Pengerjaan:</strong> {{ $transaksi->alamat_pengerjaan }}</div>
        <div class="mb-2"><strong>Catatan:</strong> {{ $transaksi->catatan_customer ?? '-' }}</div>

        <hr>

        <form action="{{ route('admin.transaksi.updateStatus', $transaksi->id_transaksi) }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="pending" @selected($transaksi->status=='pending')>Pending</option>
                    <option value="konfirmasi" @selected($transaksi->status=='konfirmasi')>Konfirmasi</option>
                    <option value="selesai" @selected($transaksi->status=='selesai')>Selesai</option>
                    <option value="batal" @selected($transaksi->status=='batal')>Batal</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary">Update Status</button>
            </div>
        </form>
    </div>
</div>

<h5>Detail Layanan</h5>
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>Layanan</th>
            <th>Harga</th>
            <th width="80">Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
    @foreach($transaksi->detail as $d)
        <tr>
            <td>{{ $d->servis->nama_layanan ?? '-' }}</td>
            <td>Rp {{ number_format($d->harga_saat_transaksi,0,',','.') }}</td>
            <td>{{ $d->quantity }}</td>
            <td>Rp {{ number_format($d->subtotal,0,',','.') }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot class="table-light">
        <tr>
            <th colspan="3" class="text-end">Total</th>
            <th>Rp {{ number_format($transaksi->total_harga,0,',','.') }}</th>
        </tr>
    </tfoot>
</table>
@endsection
