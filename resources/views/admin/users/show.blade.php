@extends('layouts.admin-cdn')
@section('title','Detail Pengguna')
@section('page_title','Detail Pengguna')

@section('content')
<div class="mb-6 flex items-start justify-between gap-4">
  <div>
    <div class="text-2xl font-semibold">Detail Pengguna</div>
    <div class="text-sm text-slate-500">Informasi akun dan riwayat transaksi</div>
  </div>

  <a href="{{ route('admin.users.index') }}"
     class="rounded-full border border-slate-200 px-5 py-2.5 hover:bg-slate-50">
    ← Kembali
  </a>
</div>

@php
  $roleColor = match($user->role) {
    'super_admin' => 'bg-purple-100 text-purple-700',
    'admin' => 'bg-blue-100 text-blue-700',
    default => 'bg-emerald-100 text-emerald-700',
  };

  // Karena $transaksi adalah paginator:
  // - total transaksi keseluruhan = $transaksi->total()
  // - total harga "halaman ini" dihitung dari items() (bukan seluruh halaman)
  $sumPage = collect($transaksi->items())->sum('total_harga');
  $countAll = $transaksi->total();
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
  {{-- PROFIL USER --}}
  <div class="rounded-2xl border border-slate-200 bg-white p-6">
    <div class="flex items-center gap-4">
      <div class="h-14 w-14 rounded-full bg-brand/10 flex items-center justify-center text-brand text-xl font-bold">
        {{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}
      </div>
      <div class="min-w-0">
        <div class="text-lg font-semibold truncate">{{ $user->nama }}</div>
        <div class="text-sm text-slate-500 truncate">{{ $user->email }}</div>
      </div>
    </div>

    <div class="mt-5 space-y-3 text-sm">
      <div class="flex items-center justify-between gap-3">
        <span class="text-slate-500">Role</span>
        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $roleColor }}">
          {{ str_replace('_',' ', ucfirst($user->role)) }}
        </span>
      </div>

      <div class="flex items-center justify-between gap-3">
        <span class="text-slate-500">Nomor HP</span>
        <span class="font-medium">{{ $user->no_hp ?? '-' }}</span>
      </div>

      <div class="flex items-center justify-between gap-3">
        <span class="text-slate-500">Alamat</span>
        <span class="font-medium text-right">{{ $user->alamat ?? '-' }}</span>
      </div>

      <div class="flex items-center justify-between gap-3">
        <span class="text-slate-500">Terdaftar</span>
        <span class="font-medium">{{ optional($user->created_at)->format('d/m/Y') }}</span>
      </div>

      <div class="pt-3 text-xs text-slate-400">
        Password disimpan dalam bentuk terenkripsi (hashed).
      </div>
    </div>
  </div>

  {{-- STAT RINGKAS --}}
  <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
      <div class="text-sm text-slate-500">Total Transaksi</div>
      <div class="text-2xl font-bold mt-1">{{ $countAll }}</div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
      <div class="text-sm text-slate-500">Total (Halaman ini)</div>
      <div class="text-2xl font-bold mt-1 text-brand">
        Rp{{ number_format($sumPage,0,',','.') }}
      </div>
      <div class="text-xs text-slate-400 mt-1">Akumulasi dari data yang tampil di page ini</div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
      <div class="text-sm text-slate-500">Status Terakhir</div>
      <div class="mt-2">
        @php $last = $transaksi->first(); @endphp
        @if($last)
          @php
            $statusBadge = match($last->status) {
              'pending' => 'bg-amber-100 text-amber-700',
              'konfirmasi' => 'bg-sky-100 text-sky-700',
              'selesai' => 'bg-emerald-100 text-emerald-700',
              'batal' => 'bg-rose-100 text-rose-700',
              default => 'bg-slate-100 text-slate-700',
            };
          @endphp
          <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusBadge }}">
            {{ ucfirst($last->status) }}
          </span>
        @else
          <span class="text-slate-400 text-sm">Belum ada</span>
        @endif
      </div>
    </div>
  </div>
</div>

{{-- RIWAYAT TRANSAKSI --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
  <div class="px-6 py-4 border-b border-slate-200">
    <div class="font-semibold">Riwayat Transaksi</div>
    <div class="text-sm text-slate-500">Daftar transaksi pengguna</div>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-brand text-white">
        <tr>
          <th class="px-4 py-3 text-left">Kode</th>
          <th class="px-4 py-3 text-left">Tanggal</th>
          <th class="px-4 py-3 text-left">Total</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-left w-32">Aksi</th>
        </tr>
      </thead>

      <tbody class="divide-y divide-slate-100">
        @forelse($transaksi as $t)
          @php
            $badge = match($t->status) {
              'pending' => 'bg-amber-100 text-amber-700',
              'konfirmasi' => 'bg-sky-100 text-sky-700',
              'selesai' => 'bg-emerald-100 text-emerald-700',
              'batal' => 'bg-rose-100 text-rose-700',
              default => 'bg-slate-100 text-slate-700',
            };
          @endphp

          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 font-medium">{{ $t->kode_invoice }}</td>

            <td class="px-4 py-3 text-slate-600">
              {{ optional($t->created_at)->format('d/m/Y') }}
            </td>

            <td class="px-4 py-3">
              Rp{{ number_format($t->total_harga,0,',','.') }}
            </td>

            <td class="px-4 py-3">
              <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">
                {{ ucfirst($t->status) }}
              </span>
            </td>

            <td class="px-4 py-3">
              <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}"
                 class="inline-flex items-center gap-1 text-brand text-sm font-medium hover:underline">
                Lihat Detail
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 5l7 7-7 7" />
                </svg>
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-4 py-10 text-center text-slate-500">
              Belum ada transaksi.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="p-4">
    {{ $transaksi->links() }}
  </div>
</div>
@endsection
