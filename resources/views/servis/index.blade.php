<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Katalog Layanan - ACPanggilan</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    body { font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    .line-clamp-2{
      display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    }
  </style>
</head>

<body class="bg-white text-slate-900">
  @include('components.navbar')

  <main class="mx-auto w-[92%] max-w-[1200px] py-8">
    {{-- HEADER --}}
    <div class="flex flex-col gap-1">
      <h1 class="text-2xl font-extrabold text-[#0e5f69] md:text-3xl">KATALOG LAYANAN KAMI</h1>
      <p class="text-sm font-semibold text-[#0e5f69]/80">Pilih layanan AC yang Anda butuhkan</p>
    </div>

    {{-- SEARCH --}}
    <form method="GET" action="{{ route('servis.index') }}" class="mt-5">
      <input type="hidden" name="kategori" value="{{ $kategori ?? 'semua' }}"/>
      <div class="relative">
        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M10 2a8 8 0 1 0 4.9 14.3l4.4 4.4 1.4-1.4-4.4-4.4A8 8 0 0 0 10 2Zm0 2a6 6 0 1 1-6 6 6 6 0 0 1 6-6Z"/>
          </svg>
        </span>

        <input
          name="q"
          value="{{ $q ?? '' }}"
          placeholder="Cari nama layanan..."
          class="w-full rounded-full border border-slate-300 bg-white py-3 pl-12 pr-32 text-sm outline-none focus:border-[#0e5f69]"
        />

        <button
          type="submit"
          class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full bg-[#0e5f69] px-5 py-2 text-sm font-extrabold text-white hover:opacity-95"
        >
          Cari
        </button>
      </div>
    </form>

    {{-- TABS --}}
    @php
      $tabsLocal = [
        'semua' => 'Semua',
        'perawatan' => 'Perawatan',
        'perbaikan' => 'Perbaikan',
        'instalasi' => 'Instalasi',
      ];

      $activeKey = $kategori ?? 'semua';

      $base = "inline-flex w-full items-center justify-center rounded-full border px-6 py-3 text-sm font-extrabold transition";
      $active = "border-[#0e5f69] bg-[#0e5f69] text-white shadow-sm";
      $idle = "border-slate-300 bg-white text-[#0e5f69]/80 hover:bg-slate-50 hover:text-[#0e5f69]";
    @endphp

    <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
      @foreach($tabsLocal as $key => $label)
        <a
          href="{{ route('servis.index', ['kategori' => $key, 'q' => $q ?? '' ]) }}"
          class="{{ $base }} {{ $activeKey === $key ? $active : $idle }}"
        >
          {{ $label }}
        </a>
      @endforeach
    </div>

    {{-- GRID --}}
    <div class="mt-6">
      @if(($services->count() ?? 0) === 0)
        <div class="rounded-3xl border border-slate-100 bg-slate-50 p-8 text-center">
          <div class="text-lg font-extrabold text-[#0e5f69]">Tidak ada layanan</div>
          <div class="mt-2 text-sm text-slate-600">Coba ganti kategori atau ubah kata kunci pencarian.</div>
        </div>
      @else
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
          @foreach($services as $s)
            <div class="group rounded-[28px] border border-slate-100 bg-white p-5 shadow-sm transition hover:shadow-md">

              {{-- CLICK AREA -> OPEN MODAL --}}
                @php
                $detailJson = json_encode([
                    'id_servis'  => $s->id_servis,
                    'nama'       => $s->nama_layanan,
                    'kategori'   => data_get($s, 'kategori.nama_kategori', 'Kategori'),
                    'deskripsi'  => $s->deskripsi ?? '',
                    'harga'      => (int) $s->harga,
                    'image_url'  => $s->image_url ?? '',
                ], JSON_UNESCAPED_UNICODE);
                @endphp
                <button type="button"
                        class="block w-full text-left"
                        data-detail='{{ $detailJson }}'>

                {{-- IMAGE --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-200">
                  @if(!empty($s->image_url))
                    <img
                      src="{{ $s->image_url }}"
                      alt="{{ $s->nama_layanan }}"
                      class="h-44 w-full object-cover transition group-hover:scale-[1.03]"
                      onerror="this.style.display='none';"
                    >
                  @else
                    <div class="grid h-44 w-full place-items-center">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-500" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2ZM5 5h14v10.59l-2.3-2.3a1 1 0 0 0-1.4 0l-2.3 2.3-3.3-3.3a1 1 0 0 0-1.4 0L5 15.59Z"/>
                      </svg>
                    </div>
                  @endif

                  <div class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-[#0e5f69]">
                    {{ $s->kategori->nama_kategori ?? 'Kategori' }}
                  </div>
                </div>

                {{-- TEXT --}}
                <div class="mt-4">
                  <div class="text-xs font-semibold text-slate-500">
                    {{ $s->kategori->nama_kategori ?? '' }}
                  </div>

                  <div class="mt-1 text-base font-extrabold text-[#0e5f69]">
                    {{ $s->nama_layanan }}
                  </div>

                  <div class="mt-2 text-sm font-extrabold text-red-500">
                    Rp{{ number_format((int)$s->harga, 0, ',', '.') }}
                  </div>

                  @if(!empty($s->deskripsi))
                    <p class="mt-2 line-clamp-2 text-sm text-slate-600">
                      {{ $s->deskripsi }}
                    </p>
                  @endif
                </div>
              </button>

            {{-- ACTION --}}
            <div class="mt-4 flex items-center justify-between">
              <a href="{{ route('servis.show', ['id_servis' => $s->id_servis]) }}"
                class="text-xs font-bold text-[#0e5f69]/80 hover:text-[#0e5f69]">
                Lihat detail
              </a>

              <a href="{{ route('servis.show', ['id_servis' => $s->id_servis]) }}"
                class="rounded-full bg-[#0e5f69] px-7 py-2 text-xs font-extrabold text-white shadow-sm hover:opacity-95">
                Tambah
              </a>
            </div>


            </div>
          @endforeach
        </div>
      @endif
    </div>

    {{-- PAGINATION (FIGMA-LIKE) --}}
    @if($services->hasPages())
      @php
        $current = $services->currentPage();
        $last = $services->lastPage();
        $side = 1;
        $start = max(2, $current - $side);
        $end   = min($last - 1, $current + $side);
        $shouldTruncate = $last > 7;
      @endphp

      <div class="mt-10 flex items-center justify-center">
        <nav class="flex flex-wrap items-center justify-center gap-2">

          {{-- Prev --}}
          @if($services->onFirstPage())
            <span class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-400">Prev</span>
          @else
            <a href="{{ $services->previousPageUrl() }}"
               class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-[#0e5f69] hover:bg-slate-50">
              Prev
            </a>
          @endif

          {{-- 1 --}}
          <a href="{{ $services->url(1) }}"
             class="rounded-full px-4 py-2 text-sm font-semibold
             {{ $current === 1 ? 'bg-[#0e5f69] text-white' : 'border border-slate-200 text-[#0e5f69] hover:bg-slate-50' }}">
            1
          </a>

          {{-- left ... --}}
          @if($shouldTruncate && $start > 2)
            <span class="px-2 text-slate-400">…</span>
          @endif

          {{-- middle --}}
          @if(!$shouldTruncate)
            @for($page = 2; $page <= $last - 1; $page++)
              <a href="{{ $services->url($page) }}"
                 class="rounded-full px-4 py-2 text-sm font-semibold
                 {{ $current === $page ? 'bg-[#0e5f69] text-white' : 'border border-slate-200 text-[#0e5f69] hover:bg-slate-50' }}">
                {{ $page }}
              </a>
            @endfor
          @else
            @for($page = $start; $page <= $end; $page++)
              <a href="{{ $services->url($page) }}"
                 class="rounded-full px-4 py-2 text-sm font-semibold
                 {{ $current === $page ? 'bg-[#0e5f69] text-white' : 'border border-slate-200 text-[#0e5f69] hover:bg-slate-50' }}">
                {{ $page }}
              </a>
            @endfor
          @endif

          {{-- right ... --}}
          @if($shouldTruncate && $end < ($last - 1))
            <span class="px-2 text-slate-400">…</span>
          @endif

          {{-- last --}}
          @if($last > 1)
            <a href="{{ $services->url($last) }}"
               class="rounded-full px-4 py-2 text-sm font-semibold
               {{ $current === $last ? 'bg-[#0e5f69] text-white' : 'border border-slate-200 text-[#0e5f69] hover:bg-slate-50' }}">
              {{ $last }}
            </a>
          @endif

          {{-- Next --}}
          @if($services->hasMorePages())
            <a href="{{ $services->nextPageUrl() }}"
               class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-[#0e5f69] hover:bg-slate-50">
              Next
            </a>
          @else
            <span class="rounded-full border border-slate-200 px-4 py-2 text-sm text-slate-400">Next</span>
          @endif

        </nav>
      </div>
    @endif

  </main>

  @include('components.footer')

  {{-- MODAL --}}
  @include('servis._detail_modal')

  {{-- MODAL SCRIPT --}}
  <script>
  (function () {
    const modal = document.getElementById('detailModal');
    if (!modal) return;

    const dmImage = document.getElementById('dmImage');
    const dmImageFallback = document.getElementById('dmImageFallback');
    const dmKategori = document.getElementById('dmKategori');
    const dmNama = document.getElementById('dmNama');
    const dmDeskripsi = document.getElementById('dmDeskripsi');
    const dmHarga = document.getElementById('dmHarga');
    const dmSubtotal = document.getElementById('dmSubtotal');
    const dmQty = document.getElementById('dmQty');
    const dmQtyInput = document.getElementById('dmQtyInput');
    const dmAddForm = document.getElementById('dmAddForm');
    const dmMinus = document.getElementById('dmMinus');
    const dmPlus = document.getElementById('dmPlus');

    let state = { harga: 0, qty: 1 };

    const rupiah = (n) => {
      try { return new Intl.NumberFormat('id-ID').format(n); }
      catch { return String(n); }
    };

    const render = () => {
      dmQty.textContent = String(state.qty);
      dmQtyInput.value = String(state.qty);
      dmSubtotal.textContent = 'Rp' + rupiah(state.harga * state.qty);
    };

    const openModal = (data) => {
      state.harga = Number(data.harga || 0);
      state.qty = 1;

      dmKategori.textContent = data.kategori || 'Kategori';
      dmNama.textContent = data.nama || 'Nama Layanan';
      dmDeskripsi.textContent = data.deskripsi || '';
      dmHarga.textContent = 'Rp' + rupiah(state.harga);
      
      modal.dataset.open = "true";
      const badge = document.getElementById('dmKategoriBadge');
      if (badge) badge.textContent = data.kategori || 'Kategori';

      if (data.image_url) {
        dmImageFallback.classList.add('hidden');
        dmImage.style.display = '';
        dmImage.src = data.image_url;
      } else {
        dmImage.style.display = 'none';
        dmImageFallback.classList.remove('hidden');
      }

      dmAddForm.action = `/cart/add/${data.id_servis}`;

      render();
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.classList.add('overflow-hidden');
    };

        const closeModal = () => {
        if (window.dmCloseModal) return window.dmCloseModal();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        };


    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-detail]');
      if (btn) {
        const raw = btn.getAttribute('data-detail');
        try {
          openModal(JSON.parse(raw));
        } catch (err) {
          console.error('Invalid data-detail JSON', err);
        }
        return;
      }

      if (e.target.matches('[data-modal-close]') || e.target.closest('[data-modal-close]')) {
        closeModal();
        return;
      }

      if (e.target === modal) {
        closeModal();
        return;
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeModal();
    });

    dmMinus?.addEventListener('click', () => {
      state.qty = Math.max(1, state.qty - 1);
      render();
    });

    dmPlus?.addEventListener('click', () => {
      state.qty = state.qty + 1;
      render();
    });
  })();
  </script>
</body>
</html>
