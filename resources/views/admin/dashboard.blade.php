@extends('layouts.admin')
@section('title','Dashboard')

@section('content')
<h3 class="mb-3">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="text-muted">Total Transaksi</div>
                <div class="fs-3 fw-bold">{{ $totalTransaksi }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="text-muted">Total Layanan</div>
                <div class="fs-3 fw-bold">{{ $totalServis }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="text-muted">Total Customer</div>
                <div class="fs-3 fw-bold">{{ $totalCustomer }}</div>
            </div>
        </div>
    </div>
</div>

<h5 class="mb-2">Transaksi Terbaru</h5>
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($transaksiBaru as $t)
        <tr>
            <td>{{ $t->kode_invoice }}</td>
            <td>{{ $t->tanggal_booking }}</td>
            <td>{{ $t->user->nama ?? '-' }}</td>
            <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
            <td>{{ ucfirst($t->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
