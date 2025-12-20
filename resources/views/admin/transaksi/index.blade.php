@extends('layouts.admin-cdn')
@section('title','Transaksi')

@section('content')
<div class="max-w-6xl">

  <div>
    <h1 class="text-3xl font-extrabold tracking-tight">Manajemen Transaksi</h1>
    <p class="text-slate-500 mt-1">Kelola semua pesanan layanan AC</p>
  </div>

  {{-- Search + tombol tambah manual --}}
  <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <form method="GET" class="flex-1">
      <input type="hidden" name="status" value="{{ request('status') }}">

      <div class="relative">
        <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
            <path d="M21 21l-4.3-4.3m1.8-5.2a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"
              stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </div>
        <input
          name="q"
          value="{{ request('q') }}"
          placeholder="Cari kode invoice atau nama customer"
          class="w-full rounded-full border border-slate-200 bg-white pl-12 pr-4 py-3 text-sm
                 focus:outline-none focus:ring-2 focus:ring-brand/30"
        />
      </div>
    </form>

    <button
      type="button"
      onclick="openModal()"
      class="inline-flex items-center justify-center gap-2 rounded-full bg-[#22A6BE] text-white px-6 py-3 font-extrabold hover:opacity-90"
    >
      <span class="text-lg leading-none">+</span>
      Tambah Pesanan Manual
    </button>
  </div>

  {{-- Tabs status --}}
  @php
    $tabBase = "px-6 py-2 rounded-full text-sm font-extrabold border transition";
    $tabOn   = "bg-[#22A6BE] text-white border-[#22A6BE]";
    $tabOff  = "bg-white text-brand border-brand hover:bg-brand hover:text-white";
    $status  = request('status');
    $q       = request('q');
  @endphp

  <div class="mt-5 rounded-2xl bg-white shadow-sm border border-slate-100 p-5">
    <div class="flex flex-wrap gap-3">
      <a href="{{ route('admin.transaksi.index', array_filter(['q'=>$q])) }}"
         class="{{ $tabBase }} {{ empty($status) ? $tabOn : $tabOff }}">Semua</a>

      <a href="{{ route('admin.transaksi.index', array_filter(['status'=>'pending','q'=>$q])) }}"
         class="{{ $tabBase }} {{ $status==='pending' ? $tabOn : $tabOff }}">Pending</a>

      <a href="{{ route('admin.transaksi.index', array_filter(['status'=>'konfirmasi','q'=>$q])) }}"
         class="{{ $tabBase }} {{ $status==='konfirmasi' ? $tabOn : $tabOff }}">Konfirmasi</a>

      <a href="{{ route('admin.transaksi.index', array_filter(['status'=>'selesai','q'=>$q])) }}"
         class="{{ $tabBase }} {{ $status==='selesai' ? $tabOn : $tabOff }}">Selesai</a>

      <a href="{{ route('admin.transaksi.index', array_filter(['status'=>'batal','q'=>$q])) }}"
         class="{{ $tabBase }} {{ $status==='batal' ? $tabOn : $tabOff }}">Dibatalkan</a>
    </div>

    {{-- Table --}}
    <div class="mt-5 overflow-x-auto">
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
          @forelse($transaksi as $t)
            @php
              $st = $t->status ?? 'pending';
              $badge = match($st) {
                'pending'    => 'bg-amber-100 text-amber-800',
                'konfirmasi' => 'bg-sky-100 text-sky-800',
                'selesai'    => 'bg-emerald-100 text-emerald-800',
                'batal'      => 'bg-rose-100 text-rose-800',
                default      => 'bg-slate-100 text-slate-700',
              };
            @endphp

            <tr class="hover:bg-slate-50">
              <td class="px-6 py-4 font-semibold text-slate-700">{{ $t->kode_invoice }}</td>

              <td class="px-6 py-4">
                <div class="font-semibold">{{ $t->user->nama ?? '-' }}</div>
                <div class="text-xs text-slate-500">{{ $t->user->no_hp ?? '-' }}</div>
              </td>

              <td class="px-6 py-4 text-slate-600">
                {{ \Carbon\Carbon::parse($t->tanggal_booking)->format('d/m/Y') }}
              </td>

              <td class="px-6 py-4 font-semibold">
                Rp{{ number_format($t->total_harga,0,',','.') }}
              </td>

              <td class="px-6 py-4">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-extrabold {{ $badge }}">
                  {{ ucfirst($st) }}
                </span>
              </td>

              <td class="px-6 py-4">
                <div class="flex items-center gap-4">
                  <a href="{{ route('admin.transaksi.show', $t->id_transaksi) }}"
                     class="font-extrabold text-brand hover:underline">
                    Lihat Detail
                  </a>

                  {{-- ✅ Hapus beneran (DELETE) --}}
                  <form action="{{ route('admin.transaksi.destroy', $t->id_transaksi) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-extrabold text-rose-500 hover:underline">
                      Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                Tidak ada transaksi.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="px-6 py-4">
      {{ $transaksi->links() }}
    </div>
  </div>
</div>

{{-- Modal UI --}}
<div id="manualModal" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-black/40" onclick="closeModal()"></div>
  <div class="relative mx-auto mt-10 w-[92%] max-w-2xl rounded-2xl bg-white shadow-xl border border-slate-100">
    <div class="px-6 py-5 border-b border-slate-100">
      <div class="flex items-center justify-between">
        <h3 class="text-xl font-extrabold">Tambah Pesanan Manual</h3>
        <button onclick="closeModal()" class="text-slate-500 hover:text-slate-800 text-2xl leading-none">&times;</button>
      </div>
    </div>

    <div class="p-6 space-y-6">
      <div class="text-slate-500 text-sm">
        (UI sesuai desain. Kalau kamu mau fitur simpan beneran, nanti kita buat route + controller + validasi + insert ke transaksi & detail_transaksi.)
      </div>

      <div class="flex items-center justify-end gap-3">
        <button onclick="closeModal()" class="rounded-xl border border-slate-200 px-6 py-2 font-extrabold hover:bg-slate-50">
          Batal
        </button>
        <button class="rounded-xl bg-[#22A6BE] text-white px-6 py-2 font-extrabold hover:opacity-90">
          Simpan
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  function openModal() {
    document.getElementById('manualModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }
  function closeModal() {
    document.getElementById('manualModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }
</script>
@endsection
