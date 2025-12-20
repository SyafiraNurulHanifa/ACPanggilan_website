<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Layanan - ACPanggilan</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    body { font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
  </style>
</head>

<body class="bg-white text-slate-900">
  @include('components.navbar')

  <main class="mx-auto w-[92%] max-w-[1200px] py-10">
    <a href="{{ route('servis.index') }}" class="text-sm font-bold text-[#0e5f69]/80 hover:text-[#0e5f69]">
      ← Kembali ke katalog
    </a>
    
    @php
      // ✅ URL gambar publik dari storage
      $img = !empty($servis->image_url) ? asset('storage/'.$servis->image_url) : null;
    @endphp

    <div class="mt-6 overflow-hidden rounded-[28px] border-4 border-[#0e5f69] bg-white shadow-xl">
      <div class="grid grid-cols-1 md:grid-cols-2">

        {{-- Image --}}
        <div class="bg-slate-200">
          @if($img)
            <img src="{{ $img }}"
                 alt="{{ $servis->nama_layanan }}"
                 class="h-[320px] w-full object-cover md:h-full">
          @else
            <div class="grid h-[320px] w-full place-items-center md:h-full">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-slate-500" viewBox="0 0 24 24" fill="currentColor">
                <path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2ZM5 5h14v10.59l-2.3-2.3a1 1 0 0 0-1.4 0l-2.3 2.3-3.3-3.3a1 1 0 0 0-1.4 0L5 15.59Z"/>
              </svg>
            </div>
          @endif
        </div>

        {{-- Content --}}
        <div class="px-6 py-7">
          <div class="text-sm font-semibold text-[#0e5f69]/80">{{ $servis->kategori->nama_kategori ?? 'Kategori' }}</div>
          <div class="mt-1 text-2xl font-extrabold text-[#0e5f69]">{{ $servis->nama_layanan }}</div>

          <p class="mt-4 text-sm leading-6 text-slate-700">
            {{ $servis->deskripsi }}
          </p>

          <div class="mt-4 text-lg font-extrabold text-red-500">
            Rp{{ number_format((int)$servis->harga, 0, ',', '.') }}
          </div>

          {{-- Qty + subtotal --}}
          <div class="mt-6">
            <div class="flex items-center gap-3">
              <div class="text-sm font-bold text-[#0e5f69]">Subtotal :</div>

              <div class="flex items-center gap-2">
                <button type="button"
                  class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-lg font-extrabold text-slate-700 hover:bg-slate-50"
                  id="minus">−</button>

                <div id="qty" class="w-10 text-center text-sm font-extrabold text-slate-800">1</div>

                <button type="button"
                  class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-lg font-extrabold text-slate-700 hover:bg-slate-50"
                  id="plus">+</button>
              </div>
            </div>

            <div class="mt-4 flex items-center justify-between rounded-full bg-[#0e5f69] px-6 py-3 text-white">
              <div class="text-sm font-extrabold">Subtotal :</div>
              <div id="subtotal" class="text-sm font-extrabold">
                Rp{{ number_format((int)$servis->harga, 0, ',', '.') }}
              </div>
            </div>
          </div>

          <div class="mt-6 grid grid-cols-1 gap-3 md:grid-cols-2">
            @auth
              <form method="POST" action="{{ route('cart.add', ['id_servis' => $servis->id_servis]) }}">
                @csrf
                <input type="hidden" name="quantity" id="qtyInput" value="1">
                <button type="submit"
                        class="w-full rounded-full bg-[#0e5f69] px-6 py-3 text-sm font-extrabold text-white hover:opacity-95">
                  Tambah ke Keranjang
                </button>
              </form>
            @else
              <a href="{{ route('login') }}"
                 class="w-full rounded-full bg-[#0e5f69] px-6 py-3 text-center text-sm font-extrabold text-white hover:opacity-95">
                Login untuk Tambah
              </a>
            @endauth

            <a href="{{ route('servis.index') }}"
               class="w-full rounded-full border-2 border-[#0e5f69] px-6 py-3 text-center text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10">
              Kembali
            </a>
          </div>
        </div>
      </div>
    </div>
  </main>

  @include('components.footer')

  <script>
    (function () {
      const harga = {{ (int)$servis->harga }};
      let qty = 1;

      const qtyEl = document.getElementById('qty');
      const subtotalEl = document.getElementById('subtotal');
      const qtyInput = document.getElementById('qtyInput');

      const rupiah = (n) => {
        try { return new Intl.NumberFormat('id-ID').format(n); }
        catch { return String(n); }
      };

      const render = () => {
        qtyEl.textContent = String(qty);
        if (qtyInput) qtyInput.value = String(qty);
        subtotalEl.textContent = 'Rp' + rupiah(harga * qty);
      };

      document.getElementById('minus')?.addEventListener('click', () => {
        qty = Math.max(1, qty - 1);
        render();
      });

      document.getElementById('plus')?.addEventListener('click', () => {
        qty = qty + 1;
        render();
      });

      render();
    })();
  </script>
</body>
</html>
