<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ACPanggilan</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        /* ===== Scroll Snap ===== */
        .snap-shell {
            scroll-snap-type: y mandatory;
            scroll-padding-top: 72px;
            /* kompensasi navbar sticky */
            overscroll-behavior-y: contain;
        }

        .snap-section {
            scroll-snap-align: start;
        }

        [id] {
            scroll-margin-top: 84px;
        }

        /* ===== Reveal ===== */
        .reveal {
            opacity: 0;
            transform: translateY(26px) scale(0.99);
            filter: blur(2px);
            transition: opacity .7s ease, transform .7s ease, filter .7s ease;
            will-change: opacity, transform, filter;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
    </style>
</head>

<body class="bg-white text-slate-900">

    {{-- NAVBAR --}}
    @include('components.navbar')

    <main class="snap-shell">

        {{-- HERO --}}
        <section class="snap-section relative overflow-hidden bg-[#0e5f69] text-white">
            {{-- Decorative blobs (palette tetap) --}}
            <div class="pointer-events-none absolute -top-24 -left-24 h-80 w-80 rounded-full bg-white/10 blur-2xl">
            </div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-white/10 blur-2xl">
            </div>

            <div class="mx-auto w-[92%] max-w-[1200px] py-14 md:py-16">
                <div class="grid items-center gap-10 md:grid-cols-2">

                    {{-- LEFT --}}
                    <div>
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold">
                            <span class="inline-flex h-2 w-2 rounded-full bg-white"></span>
                            Teknisi berpengalaman • Respon cepat • Harga transparan
                        </div>

                        <h1 class="mt-5 text-3xl font-extrabold tracking-wide md:text-5xl">
                            SOLUSI AC DINGIN &amp; BERSIH
                        </h1>
                        <p class="mt-2 text-lg font-semibold opacity-95 md:text-xl">Tanpa Ribet</p>

                        <p class="mt-5 max-w-xl text-sm leading-7 text-white/95 md:text-[16px]">
                            Layanan panggil teknisi AC profesional ke rumah Anda.
                            Pesan mudah, proses jelas, dan hasil rapi.
                        </p>

                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <a href="{{ route('servis.index') }}"
                                class="inline-flex rounded-full bg-white px-8 py-3 font-extrabold text-teal-700 shadow-sm hover:opacity-95">
                                PESAN SEKARANG
                            </a>
                            <a href="#layanan"
                                class="inline-flex rounded-full border-2 border-white/80 px-7 py-3 font-extrabold text-white hover:bg-white/10">
                                LIHAT LAYANAN
                            </a>
                        </div>

                        {{-- Trust row --}}
                        <div class="mt-8 grid grid-cols-3 gap-3 max-w-md">
                            <div class="rounded-2xl bg-white/10 px-4 py-3">
                                <div class="text-lg font-extrabold">Cepat</div>
                                <div class="text-xs text-white/80">Respon admin</div>
                            </div>
                            <div class="rounded-2xl bg-white/10 px-4 py-3">
                                <div class="text-lg font-extrabold">Rapi</div>
                                <div class="text-xs text-white/80">Teknisi terlatih</div>
                            </div>
                            <div class="rounded-2xl bg-white/10 px-4 py-3">
                                <div class="text-lg font-extrabold">Jelas</div>
                                <div class="text-xs text-white/80">Harga transparan</div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT (FIXED BADGE) --}}
                    <div class="relative">

                        {{-- MAIN CARD --}}
                        <div class="rounded-[28px] bg-white/10 p-6 pb-14 shadow-sm ring-1 ring-white/10">
                            <div class="flex items-center justify-between">
                                <div class="text-sm font-bold">Status Layanan</div>
                                <div class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">Live</div>
                            </div>

                            <div class="mt-5 grid gap-3">

                                {{-- Cuci AC --}}
                                <div class="rounded-2xl bg-white/10 p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-extrabold">Cuci AC</div>
                                        <div class="text-xs text-white/80">~ 45 menit</div>
                                    </div>
                                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full w-[70%] rounded-full bg-white/70"></div>
                                    </div>
                                </div>

                                {{-- Servis AC --}}
                                <div class="rounded-2xl bg-white/10 p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-extrabold">Servis AC</div>
                                        <div class="text-xs text-white/80">Diagnosa cepat</div>
                                    </div>
                                    <div class="mt-2 flex gap-2 text-xs text-white/80">
                                        <span class="rounded-full bg-white/10 px-3 py-1">Cek</span>
                                        <span class="rounded-full bg-white/10 px-3 py-1">Bersihkan</span>
                                        <span class="rounded-full bg-white/10 px-3 py-1">Uji</span>
                                    </div>
                                </div>

                                {{-- Isi Freon --}}
                                <div class="rounded-2xl bg-white/10 p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-extrabold">Isi Freon</div>
                                        <div class="text-xs text-white/80">Tekanan stabil</div>
                                    </div>
                                    <div class="mt-2 text-xs text-white/80">
                                        Estimasi & approval sebelum pengerjaan.
                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>

                </div>
            </div>
        </section>

        {{-- LAYANAN --}}
        <section id="layanan" class="snap-section bg-white">
            <div class="mx-auto w-[92%] max-w-[1200px] py-12 md:py-14 reveal">
                <div class="flex flex-col items-center gap-3 text-center">
                    <h2 class="text-2xl font-extrabold text-teal-700 md:text-3xl">Layanan Kami</h2>
                    <p class="max-w-2xl text-sm text-slate-600">
                        Pilih layanan sesuai kebutuhan. Klik untuk lihat detail & daftar harga.
                    </p>
                </div>

                @php
                    $items = [
                        ['label' => 'CUCI AC', 'icon' => 'cuci.png'],
                        ['label' => 'SERVIS AC', 'icon' => 'servis.png'],
                        ['label' => 'ISI FREON', 'icon' => 'freon.png'],
                        ['label' => 'PASANG AC', 'icon' => 'pasang.png'],
                        ['label' => 'BONGKAR PASANG', 'icon' => 'bongkar.png'],
                        ['label' => 'GANTI KOMPONEN', 'icon' => 'komponen.png'],
                    ];
                @endphp

                <div class="mt-10 grid grid-cols-2 gap-5 sm:grid-cols-3 md:grid-cols-6">
                    @foreach ($items as $it)
                        <a href="{{ route('servis.index') }}"
                            class="group rounded-3xl border border-slate-100 bg-white p-4 text-center shadow-sm hover:shadow-md transition">
                            <div class="mx-auto grid h-[92px] w-[92px] place-items-center rounded-2xl bg-slate-50">
                                <img src="{{ asset('images/landing/' . $it['icon']) }}" alt="{{ $it['label'] }}"
                                    class="h-[70px] w-[70px] object-contain transition group-hover:scale-[1.06]"
                                    onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                                <span class="hidden text-4xl">🛠️</span>
                            </div>
                            <div class="mt-4 text-sm font-extrabold text-teal-700">{{ $it['label'] }}</div>
                            <div class="mt-1 text-xs text-slate-500">Lihat detail</div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10 grid gap-4 md:grid-cols-3">
                    <div class="rounded-3xl border border-slate-100 bg-slate-50 p-5">
                        <div class="text-sm font-extrabold text-teal-700">Booking gampang</div>
                        <div class="mt-1 text-sm text-slate-600">Pilih layanan, isi alamat, teknisi datang.</div>
                    </div>
                    <div class="rounded-3xl border border-slate-100 bg-slate-50 p-5">
                        <div class="text-sm font-extrabold text-teal-700">Estimasi jelas</div>
                        <div class="mt-1 text-sm text-slate-600">Tidak ada biaya tersembunyi.</div>
                    </div>
                    <div class="rounded-3xl border border-slate-100 bg-slate-50 p-5">
                        <div class="text-sm font-extrabold text-teal-700">Support cepat</div>
                        <div class="mt-1 text-sm text-slate-600">Admin responsif, update status pengerjaan.</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WHY --}}
        <section class="snap-section bg-[#8fc3cc]">
            <div class="mx-auto w-[92%] max-w-[1200px] py-12 md:py-14 reveal">
                <div class="text-center">
                    <h2 class="text-2xl font-extrabold text-[#0d3a40] md:text-3xl">Mengapa ACPanggilan?</h2>
                    <p class="mt-2 text-sm text-[#0d3a40]/80">Alasan orang memilih layanan kami.</p>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    <div class="rounded-[28px] bg-white/15 p-6 ring-1 ring-white/25">
                        <div class="text-5xl">✅</div>
                        <div class="mt-3 text-lg font-extrabold text-white">TEKNISI PROFESIONAL</div>
                        <div class="mt-2 text-sm leading-6 text-white/95">
                            Teknisi berpengalaman & SOP kerja rapi untuk berbagai jenis AC.
                        </div>
                    </div>

                    <div class="rounded-[28px] bg-white/15 p-6 ring-1 ring-white/25">
                        <div class="text-5xl">⏳</div>
                        <div class="mt-3 text-lg font-extrabold text-white">LAYANAN CEPAT</div>
                        <div class="mt-2 text-sm leading-6 text-white/95">
                            Respon admin cepat dan update status pengerjaan.
                        </div>
                    </div>

                    <div class="rounded-[28px] bg-white/15 p-6 ring-1 ring-white/25">
                        <div class="text-5xl">💰</div>
                        <div class="mt-3 text-lg font-extrabold text-white">HARGA TRANSPARAN</div>
                        <div class="mt-2 text-sm leading-6 text-white/95">
                            Biaya disepakati sebelum pengerjaan. Tidak ada “tiba-tiba nambah”.
                        </div>
                    </div>
                </div>

                <div class="mt-10 rounded-[28px] bg-white/15 p-6 ring-1 ring-white/25">
                    <div class="text-center text-white font-extrabold">Cara Pesan</div>
                    <div class="mt-5 grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl bg-white/10 p-5">
                            <div class="text-xs font-bold text-white/80">STEP 1</div>
                            <div class="mt-1 text-sm font-extrabold text-white">Pilih layanan</div>
                            <div class="mt-1 text-sm text-white/90">Cuci, servis, isi freon, dll.</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-5">
                            <div class="text-xs font-bold text-white/80">STEP 2</div>
                            <div class="mt-1 text-sm font-extrabold text-white">Isi alamat & jadwal</div>
                            <div class="mt-1 text-sm text-white/90">Teknisi datang sesuai waktu.</div>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-5">
                            <div class="text-xs font-bold text-white/80">STEP 3</div>
                            <div class="mt-1 text-sm font-extrabold text-white">Pengerjaan & selesai</div>
                            <div class="mt-1 text-sm text-white/90">Pembayaran sesuai kesepakatan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA + FAQ --}}
        <section class="snap-section bg-white">
            <div class="mx-auto w-[92%] max-w-[1200px] py-12 md:py-14 reveal">
                <div class="grid gap-8 md:grid-cols-2">

                    <div class="rounded-[28px] border border-slate-100 bg-slate-50 p-7">
                        <div class="text-sm font-bold text-slate-600">Butuh teknisi hari ini?</div>
                        <div class="mt-2 text-2xl font-extrabold text-teal-700">Siap panggil teknisi AC?</div>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Pesan sekarang untuk dapatkan layanan terbaik dari teknisi profesional kami.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('servis.index') }}"
                                class="inline-flex min-w-[220px] justify-center rounded-full bg-teal-700 px-7 py-3 text-sm font-extrabold text-white hover:opacity-95">
                                PESAN SEKARANG
                            </a>
                            <a href="{{ route('servis.index') }}"
                                class="inline-flex min-w-[220px] justify-center rounded-full border-2 border-teal-700 px-7 py-3 text-sm font-extrabold text-teal-700 hover:opacity-90">
                                LIHAT LAYANAN
                            </a>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            {{-- Proses --}}
                            <div class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-teal-700/10 text-teal-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs text-slate-500">Proses</div>
                                    <div class="text-sm font-extrabold text-teal-700">Jelas</div>
                                </div>
                            </div>

                            {{-- Teknisi --}}
                            <div class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-teal-700/10 text-teal-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs text-slate-500">Teknisi</div>
                                    <div class="text-sm font-extrabold text-teal-700">Terlatih</div>
                                </div>
                            </div>

                            {{-- Harga --}}
                            <div class="flex items-center gap-3 rounded-2xl bg-white p-4 shadow-sm">
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-teal-700/10 text-teal-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z" />
                                    </svg>
                                </span>
                                <div>
                                    <div class="text-xs text-slate-500">Harga</div>
                                    <div class="text-sm font-extrabold text-teal-700">Transparan</div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="rounded-[28px] border border-slate-100 bg-white p-7">
                        <div class="text-2xl font-extrabold text-teal-700">FAQ</div>
                        <p class="mt-2 text-sm text-slate-600">Pertanyaan yang sering ditanyakan.</p>

                        <div class="mt-6 space-y-3">
                            <details class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <summary class="cursor-pointer text-sm font-extrabold text-teal-700">
                                    Apakah harga bisa berubah di tengah jalan?
                                </summary>
                                <div class="mt-2 text-sm text-slate-600">
                                    Tidak. Estimasi & persetujuan dilakukan sebelum pengerjaan.
                                </div>
                            </details>

                            <details class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <summary class="cursor-pointer text-sm font-extrabold text-teal-700">
                                    Bisa pesan untuk kantor?
                                </summary>
                                <div class="mt-2 text-sm text-slate-600">
                                    Bisa. Layanan untuk rumah maupun kantor tersedia.
                                </div>
                            </details>

                            <details class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <summary class="cursor-pointer text-sm font-extrabold text-teal-700">
                                    Bagaimana cara melihat riwayat pesanan?
                                </summary>
                                <div class="mt-2 text-sm text-slate-600">
                                    Setelah login, buka menu <b>Riwayat</b> di navbar.
                                </div>
                            </details>
                        </div>

                        <div class="mt-6 rounded-2xl bg-[#0e5f69] p-5 text-white">
                            <div class="text-sm font-extrabold">Butuh bantuan cepat?</div>
                            <div class="mt-1 text-sm text-white/90">
                                Hubungi admin untuk info layanan & jadwal.
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- FOOTER --}}
            <div class="reveal">
                @include('components.footer')
            </div>
        </section>

    </main>

    {{-- Reveal script --}}
    <script>
        (function() {
            const els = document.querySelectorAll('.reveal');

            if (!('IntersectionObserver' in window)) {
                els.forEach(el => el.classList.add('is-visible'));
                return;
            }

            const obs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.18
            });

            els.forEach(el => obs.observe(el));
        })();
    </script>

</body>

</html>
