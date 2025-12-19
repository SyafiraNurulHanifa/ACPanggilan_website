@extends('layouts.app')
@section('title','Keranjang')

@section('content')
@php
  $freeOver = (float) env('SERVICE_FEE_FREE_OVER', 0);
  $isFreeFee = ($freeOver > 0 && (float)$subtotal >= $freeOver);
@endphp

<div class="mx-auto w-[92%] max-w-[1200px] py-4 pb-10">

  {{-- Header + tombol kembali --}}
  <div class="flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <button type="button"
              onclick="history.back()"
              class="grid h-10 w-10 place-items-center rounded-full border bg-white hover:bg-slate-50"
              aria-label="Kembali">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </button>

      <div>
        <div class="text-2xl font-extrabold text-[#0e5f69]">Keranjang</div>
        <div class="text-sm text-slate-500">Periksa layanan sebelum checkout.</div>
      </div>
    </div>

    @if($isFreeFee)
      <span class="hidden sm:inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">
        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
        Gratis biaya layanan
      </span>
    @endif
  </div>

  {{-- EMPTY STATE --}}
  @if(empty($cart))
    <div class="mt-8 rounded-[28px] border-4 border-[#0e5f69] bg-white p-8 shadow-xl">
      <div class="text-xl font-extrabold text-[#0e5f69]">Keranjang masih kosong</div>
      <p class="mt-2 text-sm text-slate-600">Yuk pilih layanan dulu.</p>

      <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('servis.index') }}"
           class="inline-flex items-center justify-center rounded-full bg-[#0e5f69] px-6 py-3 text-sm font-extrabold text-white hover:opacity-95">
          Kembali ke Katalog
        </a>

        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center rounded-full border-2 border-[#0e5f69] px-6 py-3 text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10">
          Ke Home
        </a>
      </div>
    </div>

  @else
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">

      {{-- LIST ITEM --}}
      <section class="space-y-4 lg:col-span-2">
        @foreach($cart as $id_servis => $item)
          @php
            $harga = (float)($item['harga'] ?? 0);
            $qty = (int)($item['quantity'] ?? 1);
            $sub = $harga * $qty;
            $nama = $item['nama_layanan'] ?? $item['nama_servis'] ?? 'Layanan';
            $img = $item['image_url'] ?? null;
          @endphp

          <div class="rounded-[28px] border-4 border-[#0e5f69] bg-white p-5 shadow-xl">
            <div class="flex gap-4">
              {{-- thumbnail --}}
              <div class="h-20 w-20 flex-none overflow-hidden rounded-2xl bg-slate-200">
                @if(!empty($img))
                  <img src="{{ $img }}" alt="{{ $nama }}" class="h-full w-full object-cover">
                @else
                  <div class="grid h-full w-full place-items-center text-slate-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="currentColor">
                      <path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2ZM5 5h14v10.59l-2.3-2.3a1 1 0 0 0-1.4 0l-2.3 2.3-3.3-3.3a1 1 0 0 0-1.4 0L5 15.59Z"/>
                    </svg>
                  </div>
                @endif
              </div>

              {{-- content --}}
              <div class="flex-1">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <div class="text-base font-extrabold text-slate-800">{{ $nama }}</div>
                    <div class="mt-1 text-sm font-semibold text-slate-500">
                      {{ $qty }} x Rp{{ number_format($harga,0,',','.') }}
                    </div>
                  </div>

                  <form action="{{ route('cart.remove', $id_servis) }}" method="POST">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Hapus item ini?')"
                            class="grid h-10 w-10 place-items-center rounded-xl bg-white text-red-500 shadow-sm hover:bg-red-50"
                            title="Hapus">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 3h6l1 2h5v2H3V5h5l1-2zm1 6h2v10h-2V9zm4 0h2v10h-2V9zM7 9h2v10H7V9z"/>
                      </svg>
                    </button>
                  </form>
                </div>

                <div class="mt-4 flex items-center justify-between rounded-full bg-[#0e5f69] px-5 py-3 text-white">
                  <div class="text-sm font-extrabold">Subtotal item</div>
                  <div class="text-sm font-extrabold">Rp{{ number_format($sub,0,',','.') }}</div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </section>

      {{-- SUMMARY --}}
      <aside class="lg:col-span-1">
        <div class="rounded-[28px] border-4 border-[#0e5f69] bg-white p-6 shadow-xl lg:sticky lg:top-6">
          <div class="flex items-start justify-between gap-3">
            <div class="text-lg font-extrabold text-[#0e5f69]">Ringkasan</div>
            @if($isFreeFee)
              <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold text-emerald-700">
                Fee Gratis
              </span>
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
                @if((float)$biayaLayanan == 0)
                  Gratis
                @else
                  Rp{{ number_format((float)$biayaLayanan,0,',','.') }}
                @endif
              </div>
            </div>

            <div class="pt-3 border-t flex items-center justify-between">
              <div class="font-extrabold text-slate-800">Total</div>
              <div class="font-extrabold text-red-500">Rp{{ number_format((float)$total,0,',','.') }}</div>
            </div>
          </div>

          <a href="{{ route('checkout') }}"
             class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-[#0e5f69] px-6 py-4 text-sm font-extrabold text-white hover:opacity-95">
            Lanjut Checkout
          </a>

          <a href="{{ route('servis.index') }}"
             class="mt-3 inline-flex w-full items-center justify-center rounded-full border-2 border-[#0e5f69] px-6 py-3 text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10">
            Tambah Layanan
          </a>
        </div>
      </aside>

    </div>
  @endif

</div>
@endsection
