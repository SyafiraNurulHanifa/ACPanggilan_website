<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ACPanggilan') }} - @yield('title')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tailwind CDN (dibutuhkan untuk navbar/footer/popup/login_ok) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-vh-100 d-flex flex-column bg-slate-50">

@include('components.navbar')

<main class="flex-grow-1">
    <div class="container py-4">

        {{-- Alert bootstrap biasa: jangan tampilkan jika pakai popup --}}
        @if(session('success') && !session('popup_success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error') && !session('popup_error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

@include('components.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- =========================
   POPUP SUCCESS / ERROR
   ========================= --}}
@if(session('popup_success') || session('popup_error'))
  <div id="popupOverlay" class="fixed inset-0 z-[999999] flex items-center justify-center bg-black/50 p-4">
    <div id="popupCard"
         class="w-full max-w-[720px] rounded-[36px] bg-white px-8 py-10 shadow-2xl border border-slate-100 text-center
                transform transition duration-200 ease-out">

      @if(session('popup_success'))
        <div class="mx-auto mb-5 grid h-20 w-20 place-items-center rounded-3xl bg-emerald-50">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-emerald-600" viewBox="0 0 24 24" fill="currentColor">
            <path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/>
          </svg>
        </div>
        <div class="text-2xl md:text-3xl font-extrabold text-[#0e5f69]">
          Pesanan Berhasil Dibuat
        </div>
      @endif

      @if(session('popup_error'))
        <div class="mx-auto mb-5 grid h-20 w-20 place-items-center rounded-3xl bg-red-50">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-500" viewBox="0 0 24 24" fill="currentColor">
            <path d="M18.3 5.7 12 12l6.3 6.3-1.4 1.4L10.6 13.4 4.3 19.7 2.9 18.3 9.2 12 2.9 5.7 4.3 4.3l6.3 6.3 6.3-6.3z"/>
          </svg>
        </div>
        <div class="text-2xl md:text-3xl font-extrabold text-[#0e5f69]">
          Gagal Membuat Pesanan
        </div>
      @endif

      <div class="mt-7 flex flex-col sm:flex-row justify-center gap-3">
        @if(session('popup_success'))
          <a href="{{ route('transaksi.index') }}"
             class="inline-flex items-center justify-center rounded-full bg-[#0e5f69] px-7 py-3 text-sm font-extrabold text-white hover:opacity-95">
            Lihat Riwayat
          </a>
        @endif

        <button id="popupClose"
                class="inline-flex items-center justify-center rounded-full border-2 border-[#0e5f69] px-7 py-3 text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const overlay = document.getElementById('popupOverlay');
      const closeBtn = document.getElementById('popupClose');
      const card = document.getElementById('popupCard');

      function closePopup() {
        overlay?.classList.add('hidden');
      }

      closeBtn?.addEventListener('click', closePopup);

      overlay?.addEventListener('click', function (e) {
        if (e.target === overlay) closePopup();
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closePopup();
      });

      // animasi masuk halus
      if (card) {
        card.classList.add('scale-95', 'opacity-0');
        requestAnimationFrame(() => {
          card.classList.remove('scale-95', 'opacity-0');
          card.classList.add('scale-100', 'opacity-100');
        });
      }
    })();
  </script>
@endif

{{-- =========================
   MODAL LOGIN OK (tetap)
   ========================= --}}
@if(session('login_ok'))
    <div class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl border border-slate-200 relative">
            <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-100">
                <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h3 class="text-center text-lg font-extrabold tracking-wide text-slate-900">
                LOGIN BERHASIL
            </h3>

            <div class="mt-6 flex justify-center">
                <a href="{{ session('login_ok_redirect', route('home')) }}"
                   class="inline-flex items-center justify-center rounded-xl bg-[#0E6B74] px-6 py-3 text-sm font-bold text-white hover:bg-[#0B5F67]">
                    Lanjut
                </a>
            </div>
        </div>
    </div>
@endif

</body>
</html>
