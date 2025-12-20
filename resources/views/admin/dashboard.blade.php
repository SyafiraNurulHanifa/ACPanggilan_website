@extends('layouts.admin-cdn')
@section('title','Dashboard')

@section('content')
<div class="max-w-6xl">
  <div class="flex items-start justify-between gap-4">
    <div>
      <h1 class="text-3xl font-extrabold tracking-tight">Dashboard Admin</h1>
      <p class="text-slate-500 mt-1">Selamat datang di admin panel ACPanggilan</p>
    </div>

    {{-- Opsional: akses cepat ke laporan (export ada di sana) --}}
    <a href="{{ route('admin.laporan.index') }}"
       class="shrink-0 rounded-full bg-[#22A6BE] text-white px-6 py-3 font-extrabold hover:opacity-90">
      Ke Laporan
    </a>
  </div>

  {{-- CARDS --}}
  <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Pendapatan Hari Ini</div>
          <div class="mt-2 text-xl font-extrabold">
            Rp{{ number_format($pendapatanHariIni, 0, ',', '.') }}
          </div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center">
          <span class="text-2xl">💰</span>
        </div>
      </div>
    </div>

    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Pesanan Pending</div>
          <div class="mt-2 text-xl font-extrabold">{{ $pesananPending }}</div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-sky-100 flex items-center justify-center">
          <span class="text-2xl">💳</span>
        </div>
      </div>
    </div>

    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Sedang Diproses</div>
          <div class="mt-2 text-xl font-extrabold">{{ $sedangDiproses }}</div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center">
          <span class="text-2xl">✅</span>
        </div>
      </div>
    </div>

    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Transaksi Bulan Ini</div>
          <div class="mt-2 text-xl font-extrabold">{{ $transaksiBulanIni }}</div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center">
          <span class="text-2xl">🗓️</span>
        </div>
      </div>
    </div>
  </div>

  @php
    // Jika ada transaksi berstatus pending di daftar ini, anggap tabel ini benar-benar "menunggu konfirmasi"
    $isPendingList = collect($pesananMenunggu ?? [])->contains(fn($x) => ($x->status ?? null) === 'pending');
    $tableTitle = $isPendingList ? 'Pesanan Menunggu Konfirmasi' : 'Transaksi Terbaru';
  @endphp

  {{-- TABLE --}}
  <div class="mt-10 rounded-2xl bg-white shadow-sm border border-slate-100">
    <div class="px-6 py-5 border-b border-slate-100">
      <div class="flex items-center justify-between gap-3">
        <h2 class="text-xl font-extrabold">{{ $tableTitle }}</h2>

        @if(!$isPendingList)
          <span class="text-sm text-slate-500">
            (Tidak ada pending, menampilkan data terbaru)
          </span>
        @endif
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-brand text-white">
          <tr>
            <th class="text-left font-semibold px-6 py-3">INVOICE</th>
            <th class="text-left font-semibold px-6 py-3">CUSTOMER</th>
            <th class="text-left font-semibold px-6 py-3">TANGGAL BOOKING</th>
            <th class="text-left font-semibold px-6 py-3">TOTAL</th>
            <th class="text-left font-semibold px-6 py-3">STATUS</th>
            <th class="text-left font-semibold px-6 py-3">AKSI</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
        @forelse($pesananMenunggu as $t)
          @php
            $status = $t->status ?? '-';
            $badge = match($status) {
              'pending' => 'bg-amber-100 text-amber-800',
              'konfirmasi' => 'bg-sky-100 text-sky-800',
              'selesai' => 'bg-emerald-100 text-emerald-800',
              'batal' => 'bg-rose-100 text-rose-800',
              default => 'bg-slate-100 text-slate-700'
            };
          @endphp

          <tr class="hover:bg-slate-50">
            <td class="px-6 py-4 font-semibold text-slate-700">
              {{ $t->kode_invoice }}
            </td>

            <td class="px-6 py-4">
              <div class="font-semibold">{{ $t->user->nama ?? '-' }}</div>
              <div class="text-slate-500 text-xs">{{ $t->user->no_hp ?? '-' }}</div>
            </td>

            <td class="px-6 py-4 text-slate-600">
              {{ \Illuminate\Support\Carbon::parse($t->tanggal_booking)->format('d/m/Y') }}
            </td>

            <td class="px-6 py-4 font-semibold">
              Rp{{ number_format($t->total_harga, 0, ',', '.') }}
            </td>

            <td class="px-6 py-4">
              <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badge }}">
                {{ ucfirst($status) }}
              </span>
            </td>

            <td class="px-6 py-4">
              <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}"
                 class="font-semibold text-brand hover:underline">
                Lihat Detail
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
              Belum ada transaksi untuk ditampilkan.
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
