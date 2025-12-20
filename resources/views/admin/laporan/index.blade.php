@extends('layouts.admin-cdn')
@section('title','Laporan')

@section('content')
<div class="max-w-6xl">

  {{-- Header --}}
  <div>
    <h1 class="text-3xl font-extrabold tracking-tight">Laporan</h1>
    <p class="text-slate-500 mt-1">Rekap pendapatan dan export transaksi</p>
  </div>

  {{-- Filter + Download (layout sesuai desain: filter bar + tombol di kanan) --}}
  <div class="mt-6 rounded-2xl bg-white shadow-sm border border-slate-100">
    <div class="p-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">

      {{-- Form filter --}}
      <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 items-end w-full lg:max-w-3xl">
        <div>
          <label class="text-sm font-semibold text-slate-700">Tanggal Mulai</label>
          <div class="mt-2">
            <input
              type="date"
              name="tanggal_dari"
              value="{{ $tanggalDari }}"
              class="w-full rounded-full border border-slate-200 px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30"
            />
          </div>
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">Tanggal Selesai</label>
          <div class="mt-2">
            <input
              type="date"
              name="tanggal_sampai"
              value="{{ $tanggalSampai }}"
              class="w-full rounded-full border border-slate-200 px-5 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand/30"
            />
          </div>
        </div>

        <div class="flex sm:justify-start lg:justify-end">
          <button
            class="w-full lg:w-auto rounded-full bg-[#22A6BE] text-white px-12 py-3 font-extrabold hover:opacity-90"
          >
            Filter
          </button>
        </div>
      </form>

      {{-- Tombol download (kanan) --}}
      <div class="flex flex-wrap gap-3 lg:justify-end">
        <a
          href="{{ route('admin.transaksi.export.pdf', request()->query()) }}"
          class="rounded-full bg-brand text-white px-7 py-3 font-extrabold hover:opacity-90"
        >
          Download PDF
        </a>

        <a
          href="{{ route('admin.transaksi.export.excel', request()->query()) }}"
          class="rounded-full border border-slate-200 bg-white px-7 py-3 font-extrabold hover:bg-slate-50"
        >
          Download Excel
        </a>
      </div>

    </div>
  </div>

  {{-- Cards ringkasan --}}
  <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Pendapatan Hari Ini</div>
          <div class="mt-2 text-xl font-extrabold">
            Rp{{ number_format($pendapatanHariIni,0,',','.') }}
          </div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amber-100 flex items-center justify-center text-2xl">💰</div>
      </div>
    </div>

    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Sedang Diproses</div>
          <div class="mt-2 text-xl font-extrabold">{{ $sedangDiproses }}</div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center text-2xl">✅</div>
      </div>
    </div>

    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm text-slate-500">Transaksi Bulan Ini</div>
          <div class="mt-2 text-xl font-extrabold">{{ $transaksiBulanIni }}</div>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center text-2xl">🗓️</div>
      </div>
    </div>
  </div>

  {{-- Rekap Pendapatan --}}
  <div class="mt-8 rounded-2xl bg-white shadow-sm border border-slate-100">
    <div class="px-6 py-5 border-b border-slate-100">
      <h2 class="text-xl font-extrabold">Rekap Pendapatan</h2>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-brand text-white">
          <tr>
            <th class="text-left font-semibold px-6 py-3">TANGGAL</th>
            <th class="text-center font-semibold px-6 py-3">JUMLAH TRANSAKSI</th>
            <th class="text-right font-semibold px-6 py-3">TOTAL PESANAN</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
          @forelse($rekap as $r)
            <tr class="hover:bg-slate-50">
              <td class="px-6 py-4 font-semibold text-slate-800">
                {{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('l, j F Y') }}
              </td>
              <td class="px-6 py-4 text-center text-slate-700">
                {{ $r->jumlah_transaksi }}
              </td>
              <td class="px-6 py-4 text-right font-extrabold text-slate-800">
                Rp{{ number_format($r->total_pesanan,0,',','.') }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-6 py-10 text-center text-slate-500">
                Tidak ada data pada rentang tanggal ini.
              </td>
            </tr>
          @endforelse

          {{-- TOTAL row --}}
          <tr class="bg-slate-50">
            <td class="px-6 py-4 font-extrabold">TOTAL</td>
            <td class="px-6 py-4 text-center font-extrabold">{{ $totalTransaksi }}</td>
            <td class="px-6 py-4 text-right font-extrabold">
              Rp{{ number_format($totalPendapatan,0,',','.') }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
