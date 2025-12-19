@extends('layouts.admin')
@section('title','Detail User')

@section('content')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm mb-3">← Kembali</a>

<div class="card mb-3">
    <div class="card-body">
        <h5 class="fw-bold mb-2">{{ $user->nama }}</h5>
        <div><strong>Email:</strong> {{ $user->email }}</div>
        <div><strong>No HP:</strong> {{ $user->no_hp }}</div>
        <div><strong>Alamat:</strong> {{ $user->alamat ?? '-' }}</div>
        <div><strong>Role:</strong> <span class="badge bg-secondary">{{ $user->role }}</span></div>
    </div>
</div>

<h5>Riwayat Transaksi</h5>
<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>Kode</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($transaksi as $t)
        <tr>
            <td>{{ $t->kode_invoice }}</td>
            <td>{{ $t->tanggal_booking }}</td>
            <td>Rp {{ number_format($t->total_harga,0,',','.') }}</td>
            <td>{{ ucfirst($t->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Tidak ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $transaksi->links() }}
@endsection
