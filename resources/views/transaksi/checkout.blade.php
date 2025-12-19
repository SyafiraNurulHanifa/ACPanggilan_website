@extends('layouts.app')
@section('title','Checkout')

@section('content')
@php
  $user = auth()->user();
  $freeOver = (float) env('SERVICE_FEE_FREE_OVER', 0);
  $isFreeFee = ($freeOver > 0 && (float)$subtotal >= $freeOver);
@endphp

<div class="mx-auto w-[92%] max-w-[1200px] py-4 pb-10">

  {{-- Header --}}
  <div class="flex items-center gap-3">
    <a href="{{ route('cart.index') }}"
       class="grid h-10 w-10 place-items-center rounded-full border bg-white hover:bg-slate-50">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
      </svg>
    </a>

    <div>
      <div class="text-2xl font-extrabold text-[#0e5f69]">Halaman Pemesanan</div>
      <div class="text-sm text-slate-500">Isi data untuk booking layanan.</div>
    </div>
  </div>

  @if (empty($cart))
    <div class="mt-8 rounded-[28px] border-4 border-[#0e5f69] bg-white p-8 shadow-xl">
      <div class="text-xl font-extrabold text-[#0e5f69]">Keranjang kamu kosong</div>
      <p class="mt-2 text-sm text-slate-600">Silakan pilih layanan dulu sebelum checkout.</p>
      <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('servis.index') }}"
           class="inline-flex items-center justify-center rounded-full bg-[#0e5f69] px-6 py-3 text-sm font-extrabold text-white hover:opacity-95">
          Kembali ke Katalog
        </a>
      </div>
    </div>
  @else

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">

      {{-- LEFT --}}
      <div class="space-y-6 lg:col-span-2">

        {{-- Ringkasan Pesanan --}}
        <section class="rounded-[28px] border-4 border-[#0e5f69] bg-white p-6 shadow-xl">
          <div class="flex items-center justify-between gap-4">
            <div class="text-lg font-extrabold text-[#0e5f69]">Ringkasan Pesanan</div>

            @if ($isFreeFee)
              <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Gratis biaya layanan
              </span>
            @endif
          </div>

          <div class="mt-4 space-y-3">
            @foreach ($cart as $id_servis => $item)
              <div class="flex items-start justify-between gap-4 rounded-2xl bg-slate-50 p-4">
                <div>
                  <div class="text-base font-extrabold text-slate-800">{{ $item['nama_layanan'] ?? 'Layanan' }}</div>
                  <div class="mt-1 text-sm font-semibold text-slate-500">
                    {{ (int)($item['quantity'] ?? 1) }} x Rp{{ number_format((float)($item['harga'] ?? 0),0,',','.') }}
                  </div>
                </div>

                <div class="flex items-center gap-3">
                  <div class="text-sm font-extrabold text-slate-700">
                    Rp{{ number_format(((float)($item['harga'] ?? 0) * (int)($item['quantity'] ?? 1)),0,',','.') }}
                  </div>

                  <form action="{{ route('cart.remove', $id_servis) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="grid h-10 w-10 place-items-center rounded-xl bg-white text-red-500 shadow-sm hover:bg-red-50"
                            title="Hapus item">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 3h6l1 2h5v2H3V5h5l1-2zm1 6h2v10h-2V9zm4 0h2v10h-2V9zM7 9h2v10H7V9z"/>
                      </svg>
                    </button>
                  </form>
                </div>
              </div>
            @endforeach
          </div>
        </section>

        {{-- Form Booking --}}
        <form action="{{ route('checkout.process') }}" method="POST"
              class="rounded-[28px] border-4 border-[#0e5f69] bg-white p-6 shadow-xl">
          @csrf

          <div class="space-y-4">
            <div>
              <div class="text-sm font-extrabold text-slate-700">Tanggal Booking</div>
              <input type="date" name="tanggal_booking" id="tanggal_booking"
                     required min="{{ now()->toDateString() }}"
                     value="{{ old('tanggal_booking') }}"
                     class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none focus:ring-2 focus:ring-[#0e5f69]/20">
              <div class="mt-2 text-xs text-slate-500">Minimal booking: hari ini.</div>
            </div>

            <div>
              <div class="text-sm font-extrabold text-slate-700">Alamat Pengerjaan</div>
              <textarea name="alamat_pengerjaan" rows="3" required
                        class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none focus:ring-2 focus:ring-[#0e5f69]/20">{{ old('alamat_pengerjaan', $user->alamat ?? '') }}</textarea>
            </div>

            <div>
              <div class="text-sm font-extrabold text-slate-700">Catatan Tambahan (Opsional)</div>
              <input type="text" name="catatan_customer"
                     value="{{ old('catatan_customer') }}"
                     placeholder="Contoh: Datang jam 10 pagi"
                     class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold outline-none focus:ring-2 focus:ring-[#0e5f69]/20">
            </div>
          </div>

          <button type="submit"
                  class="mt-6 w-full rounded-full bg-[#0e5f69] px-6 py-4 text-sm font-extrabold text-white hover:opacity-95">
            Kirim Pesanan
          </button>
        </form>
      </div>

      {{-- RIGHT --}}
      <aside class="lg:col-span-1">
        <div class="rounded-[28px] border-4 border-[#0e5f69] bg-white p-6 shadow-xl lg:sticky lg:top-6">
          <div class="flex items-start justify-between gap-3">
            <div class="text-lg font-extrabold text-[#0e5f69]">Total Pembayaran</div>
            @if ($isFreeFee)
              <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold text-emerald-700">Fee Gratis</span>
            @endif
          </div>

          <div class="mt-5 space-y-3 text-sm">
            <div class="flex items-center justify-between">
              <div class="font-semibold text-slate-600">Subtotal</div>
              <div class="font-extrabold text-slate-700">Rp{{ number_format((float)$subtotal,0,',','.') }}</div>
            </div>

            <div class="flex items-center justify-between">
              <div class="font-semibold text-slate-600">Biaya Layanan</div>
              <div class="font-extrabold text-slate-700">
                @if ((float)$biayaLayanan == 0) Gratis
                @else Rp{{ number_format((float)$biayaLayanan,0,',','.') }}
                @endif
              </div>
            </div>

            <div class="pt-3 border-t flex items-center justify-between">
              <div class="font-extrabold text-slate-800">Total</div>
              <div class="font-extrabold text-red-500">Rp{{ number_format((float)$total,0,',','.') }}</div>
            </div>
          </div>
        </div>
      </aside>

    </div>
  @endif
</div>

<script>
  // Min-date front-end (timezone-safe)
  (function () {
    const el = document.getElementById('tanggal_booking');
    if (!el) return;
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    el.min = `${yyyy}-${mm}-${dd}`;
    if (el.value && el.value < el.min) el.value = '';
  })();
</script>
@endsection
