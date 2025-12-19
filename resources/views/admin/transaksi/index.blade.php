@extends('layouts.app')
@section('title','Pesanan Saya')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h3 class="mb-0">Pesanan Saya</h3>
  <a href="{{ route('servis.index') }}" class="btn btn-sm btn-outline-secondary">Tambah Layanan</a>
</div>

<div class="table-responsive">
  <table class="table table-bordered align-middle">
      <thead class="table-light">
          <tr>
              <th style="width: 160px;">Kode</th>
              <th style="width: 140px;">Tanggal</th>
              <th style="width: 140px;">Total</th>
              <th style="width: 120px;">Status</th>
              <th>Detail</th>
          </tr>
      </thead>

      <tbody>
      @forelse($transaksi as $t)
          @php
            $status = strtolower($t->status ?? 'pending');
            $badge = match($status) {
              'pending' => 'bg-warning text-dark',
              'proses', 'diproses', 'process' => 'bg-info text-dark',
              'selesai', 'done', 'completed' => 'bg-success',
              'batal', 'cancel', 'canceled' => 'bg-danger',
              default => 'bg-secondary',
            };
          @endphp

          <tr>
              <td class="fw-bold">{{ $t->kode_invoice }}</td>
              <td>{{ \Carbon\Carbon::parse($t->tanggal_booking)->format('d M Y') }}</td>
              <td class="fw-bold">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
              <td>
                <span class="badge {{ $badge }}">{{ ucfirst($t->status) }}</span>
              </td>
              <td>
                  <ul class="mb-0">
                      @foreach($t->detail as $d)
                          <li>{{ $d->servis->nama_layanan ?? '-' }} ({{ $d->quantity }}x)</li>
                      @endforeach
                  </ul>
              </td>
          </tr>
      @empty
          <tr>
              <td colspan="5" class="text-center text-muted">Belum ada transaksi.</td>
          </tr>
      @endforelse
      </tbody>
  </table>
</div>

{{ $transaksi->links() }}
@endsection
