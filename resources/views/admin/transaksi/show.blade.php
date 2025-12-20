@extends('layouts.admin-cdn')
@section('title','Detail Pesanan')

@section('content')
@php
  // status transaksi: pending / konfirmasi / selesai / batal
  $status = strtolower($transaksi->status ?? 'pending');

  $badgeMap = [
    'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
    'konfirmasi' => 'bg-sky-100 text-sky-800 border-sky-200',
    'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
    'batal' => 'bg-rose-100 text-rose-800 border-rose-200',
  ];
  $badgeClass = $badgeMap[$status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<div class="max-w-6xl">

  {{-- Header / Back --}}
  <div class="flex items-center gap-4">
    <a href="{{ route('admin.transaksi.index') }}"
       class="inline-flex items-center gap-2 text-slate-700 hover:text-slate-900">
      <span class="text-2xl leading-none">←</span>
      <span class="font-semibold">Kembali ke Transaksi</span>
    </a>
  </div>

  {{-- Title + Status --}}
  <div class="mt-5 flex items-start justify-between gap-4">
    <div>
      <h1 class="text-3xl font-extrabold tracking-tight">Detail Pesanan</h1>
      <div class="mt-2 text-slate-600 font-semibold">
        {{ $transaksi->kode_invoice ?? '-' }}
      </div>
    </div>

    <span class="inline-flex items-center rounded-full border px-5 py-2 text-sm font-extrabold {{ $badgeClass }}">
      {{ ucfirst($status) }}
    </span>
  </div>

  {{-- Layout cards --}}
  <div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6">

    {{-- Card: Informasi Customer --}}
    <div class="lg:col-span-5 rounded-2xl bg-white shadow-[0_8px_20px_rgba(15,23,42,0.08)] border border-slate-100 p-7">
      <h2 class="text-xl font-extrabold text-slate-800">Informasi Customer</h2>

      <div class="mt-6 space-y-6 text-slate-800">
        <div>
          <div class="text-sm text-slate-500 font-semibold">Nama</div>
          <div class="mt-1 font-semibold">{{ $transaksi->user->nama ?? '-' }}</div>
        </div>

        <div>
          <div class="text-sm text-slate-500 font-semibold">Telepon</div>
          <div class="mt-1 font-semibold">{{ $transaksi->user->no_hp ?? '-' }}</div>
        </div>

        <div>
          <div class="text-sm text-slate-500 font-semibold">Alamat</div>
          <div class="mt-1 font-semibold">
            {{ $transaksi->alamat_pengerjaan ?? ($transaksi->user->alamat ?? '-') }}
          </div>
        </div>

        <div>
          <div class="text-sm text-slate-500 font-semibold">Tanggal Booking</div>
          <div class="mt-1 font-semibold">
            {{ \Carbon\Carbon::parse($transaksi->tanggal_booking)->format('d/m/Y') }}
          </div>
        </div>

        <div>
          <div class="text-sm text-slate-500 font-semibold">Catatan</div>
          <div class="mt-1 font-semibold">
            {{ $transaksi->catatan_customer ?: '-' }}
          </div>
        </div>
      </div>
    </div>

    {{-- Card: Table layanan --}}
    <div class="lg:col-span-7 space-y-6">

      <div class="rounded-2xl bg-white shadow-[0_8px_20px_rgba(15,23,42,0.08)] border border-slate-100 p-0 overflow-hidden">
        <div class="flex items-center justify-between px-7 py-5">
          <h2 class="text-xl font-extrabold text-slate-800">Informasi Customer</h2>

          {{-- advance: tombol tambah layanan (opsional) --}}
          <a href="{{ route('admin.transaksi.show', $transaksi->id_transaksi) }}"
             class="inline-flex items-center gap-2 text-sky-600 font-extrabold hover:underline">
            <span class="text-2xl leading-none">＋</span>
            <span class="text-sm">Tambah Layanan</span>
          </a>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-brand text-white">
              <tr>
                <th class="px-6 py-3 text-left font-semibold">Layanan</th>
                <th class="px-6 py-3 text-center font-semibold">Jumlah</th>
                <th class="px-6 py-3 text-right font-semibold">Harga</th>
                <th class="px-6 py-3 text-right font-semibold">Subtotal</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse($transaksi->detail as $d)
                <tr class="hover:bg-slate-50">
                  <td class="px-6 py-4 font-semibold text-slate-800">
                    {{ $d->servis->nama_layanan ?? '-' }}
                  </td>
                  <td class="px-6 py-4 text-center font-semibold text-slate-700">
                    {{ $d->quantity }}
                  </td>
                  <td class="px-6 py-4 text-right text-slate-700">
                    Rp{{ number_format($d->harga_saat_transaksi ?? 0,0,',','.') }}
                  </td>
                  <td class="px-6 py-4 text-right font-semibold text-slate-800">
                    Rp{{ number_format($d->subtotal ?? 0,0,',','.') }}
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                    Detail layanan belum ada.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="px-7 py-6 flex justify-end">
          <div class="text-right font-extrabold">
            <div class="text-slate-700">Total:</div>
            <div class="text-red-500 text-lg">
              Rp{{ number_format($transaksi->total_harga ?? 0,0,',','.') }}
            </div>
          </div>
        </div>
      </div>

      {{-- Card: Aksi --}}
      <div class="rounded-2xl bg-white shadow-[0_8px_20px_rgba(15,23,42,0.08)] border border-slate-100 p-7">
        <h2 class="text-xl font-extrabold text-slate-800">Aksi Untuk Pesanan</h2>

        {{-- PENDING: Terima / Tolak --}}
        @if($status === 'pending')
          <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
            <form method="POST" action="{{ route('admin.transaksi.updateStatus', $transaksi->id_transaksi) }}">
              @csrf
              <input type="hidden" name="status" value="konfirmasi">
              <button type="submit"
                class="w-full rounded-full bg-[#22A6BE] text-white py-3 font-extrabold hover:opacity-90">
                Terima
              </button>
            </form>

            <button type="button" id="btnTolak"
              class="w-full rounded-full bg-rose-500 text-white py-3 font-extrabold hover:opacity-90">
              Tolak
            </button>
          </div>

        {{-- KONFIRMASI: Selesai dan Bayar --}}
        @elseif($status === 'konfirmasi')
          <form method="POST" action="{{ route('admin.transaksi.updateStatus', $transaksi->id_transaksi) }}" class="mt-6">
            @csrf
            <input type="hidden" name="status" value="selesai">
            <button type="submit"
              class="w-full rounded-full bg-[#22A6BE] text-white py-3 font-extrabold hover:opacity-90">
              Selesai dan Bayar
            </button>
          </form>

        {{-- SELESAI --}}
        @elseif($status === 'selesai')
          <div class="mt-6 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 font-extrabold text-center">
            Pesanan selesai
          </div>

        {{-- BATAL --}}
        @elseif($status === 'batal')
          <div class="mt-6 rounded-full bg-rose-50 border border-rose-200 text-rose-700 px-6 py-4 font-extrabold text-center">
            Pesanan dibatalkan
          </div>

        @else
          <div class="mt-6 rounded-full bg-slate-50 border border-slate-200 text-slate-700 px-6 py-4 font-extrabold text-center">
            Status tidak dikenali.
          </div>
        @endif
      </div>

    </div>
  </div>
</div>

{{-- MODAL: Konfirmasi Tolak --}}
<div id="modalTolak" class="fixed inset-0 hidden items-center justify-center p-6 z-50">
  <div class="absolute inset-0 bg-black/35"></div>

  <div class="relative w-full max-w-2xl rounded-3xl bg-white shadow-[0_30px_80px_rgba(0,0,0,0.25)] p-10">
    <h3 class="text-3xl font-extrabold text-center text-slate-900">
      Apakah Anda Yakin Menolak Pesanan Ini?
    </h3>

    <div class="mt-10 grid grid-cols-2 gap-6">
      <button type="button" id="btnBatalModal"
        class="w-full rounded-full bg-[#22A6BE] text-white py-3 font-extrabold hover:opacity-90">
        Batal
      </button>

      <form method="POST" action="{{ route('admin.transaksi.updateStatus', $transaksi->id_transaksi) }}">
        @csrf
        <input type="hidden" name="status" value="batal">
        <button type="submit"
          class="w-full rounded-full bg-rose-500 text-white py-3 font-extrabold hover:opacity-90">
          Tolak
        </button>
      </form>
    </div>
  </div>
</div>

{{-- MODAL: Success (auto tampil jika session success) --}}
@if(session('success'))
  <div id="modalSuccess" class="fixed inset-0 flex items-center justify-center p-6 z-50">
    <div class="absolute inset-0 bg-black/35"></div>

    <div class="relative w-full max-w-2xl rounded-3xl bg-white shadow-[0_30px_80px_rgba(0,0,0,0.25)] p-12 text-center">
      <div class="mx-auto w-20 h-20 rounded-full bg-yellow-100 flex items-center justify-center text-4xl">✅</div>
      <div class="mt-8 text-3xl font-extrabold text-slate-900">
        {{ session('success') }}
      </div>
      <button type="button" id="btnCloseSuccess"
        class="mt-10 rounded-full bg-brand text-white px-10 py-3 font-extrabold hover:opacity-90">
        OK
      </button>
    </div>
  </div>
@endif

@if(session('error'))
  <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
    {{ session('error') }}
  </div>
@endif

<script>
  // Modal Tolak
  const modalTolak = document.getElementById('modalTolak');
  const btnTolak = document.getElementById('btnTolak');
  const btnBatalModal = document.getElementById('btnBatalModal');

  if (btnTolak) {
    btnTolak.addEventListener('click', () => {
      modalTolak.classList.remove('hidden');
      modalTolak.classList.add('flex');
    });
  }

  if (btnBatalModal) {
    btnBatalModal.addEventListener('click', () => {
      modalTolak.classList.add('hidden');
      modalTolak.classList.remove('flex');
    });
  }

  // Modal Success (kalau ada)
  const modalSuccess = document.getElementById('modalSuccess');
  const btnCloseSuccess = document.getElementById('btnCloseSuccess');
  if (btnCloseSuccess && modalSuccess) {
    btnCloseSuccess.addEventListener('click', () => {
      modalSuccess.remove();
    });
  }
</script>
@endsection
