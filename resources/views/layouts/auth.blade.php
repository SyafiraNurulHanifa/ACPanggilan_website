<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ACPanggilan - @yield('title')</title>

    {{-- Tailwind CDN (tanpa npm, cepat) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font (mirip desain modern figma) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    </style>
</head>

<body class="bg-white">

    {{-- Flash Error/Success (simple) --}}
    <div class="fixed top-4 left-1/2 -translate-x-1/2 z-[9999] w-[92%] max-w-xl space-y-2">
        @if(session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 shadow">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @yield('content')

    {{-- Modal Login Berhasil (sesuai desain figma ke-3) --}}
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

    <script>
        // Toggle show/hide password
        function togglePass(btnId, inputId){
            const btn = document.getElementById(btnId);
            const input = document.getElementById(inputId);
            if(!btn || !input) return;

            btn.addEventListener('click', () => {
                const isPass = input.type === 'password';
                input.type = isPass ? 'text' : 'password';
                btn.innerHTML = isPass ? 'Sembunyi' : 'Lihat';
            });
        }
    </script>
</body>
</html>
