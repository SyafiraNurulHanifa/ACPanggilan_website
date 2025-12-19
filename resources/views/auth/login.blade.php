@extends('layouts.auth')
@section('title','Login')

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

    {{-- LEFT PANEL --}}
    <section class="relative hidden lg:block bg-[#0E6B74] text-white overflow-hidden">
        {{-- bubbles --}}
        <div class="absolute -top-16 -left-16 h-44 w-44 rounded-full bg-[#BFE7EC]/60"></div>
        <div class="absolute -bottom-24 -right-24 h-64 w-64 rounded-full bg-[#BFE7EC]/40"></div>

        <div class="px-14 py-14">
            <h1 class="text-5xl font-extrabold leading-none">ACPanggilan</h1>
            <div class="mt-3 h-[3px] w-48 rounded-full bg-white/80"></div>

            <div class="mt-6">
                <p class="font-bold tracking-wide">SOLUSI AC DINGIN & BERSIH</p>
                <p class="text-sm opacity-90">Tanpa Ribet</p>

                <p class="mt-3 text-xs opacity-90 max-w-md leading-relaxed">
                    Masuk untuk memesan layanan teknisi AC profesional<br>
                    Cepat, Mudah, dan Terpercaya.
                </p>
            </div>

            {{-- Placeholder gambar (ganti kalau sudah punya asset) --}}
            <div class="mt-6 w-[340px] h-[240px] rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center">
                <div class="w-[260px] h-[175px] bg-white rounded-xl flex items-center justify-center text-slate-800 font-semibold">
                    IMAGE
                </div>
            </div>

            {{-- badges bawah --}}
            <div class="mt-7 flex gap-5">
                @php
                  $badges = [
                    ['Teknisi', 'Bersertifikat'],
                    ['Harga', 'Transparan'],
                    ['Layanan', 'Cepat'],
                  ];
                @endphp

                @foreach($badges as $b)
                    <div class="w-24 h-[76px] rounded-full bg-white text-slate-900 shadow-lg flex flex-col items-center justify-center text-[10px] text-center px-3">
                        <div class="w-6 h-6 rounded-md bg-[#E6F3F5] text-[#0E6B74] flex items-center justify-center font-extrabold mb-1">
                            ✓
                        </div>
                        <div class="leading-tight">
                            {{ $b[0] }}<br>{{ $b[1] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- RIGHT PANEL --}}
    <section class="bg-white flex items-center justify-center px-5 py-10">
        <div class="w-full max-w-xl">
            <div class="rounded-2xl border border-slate-100 shadow-[0_18px_45px_rgba(15,23,42,.08)] p-6">

                {{-- Tab --}}
                <div class="rounded-full bg-[#0E6B74] p-1 flex gap-1">
                    <a href="{{ route('login') }}"
                       class="flex-1 text-center rounded-full py-2.5 text-sm font-bold bg-white text-[#0E6B74]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="flex-1 text-center rounded-full py-2.5 text-sm font-bold text-white/90">
                        Daftar
                    </a>
                </div>

                <form class="mt-6" action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">Alamat Email</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    ✉
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       placeholder="Masukkan email anda"
                                       class="w-full rounded-full border border-slate-200 py-3 pl-11 pr-4 text-sm outline-none focus:ring-4 focus:ring-[#0E6B74]/10 focus:border-[#0E6B74]/50">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-2">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    🔒
                                </span>
                                <input id="login_password" type="password" name="password" required
                                       placeholder="Masukkan password"
                                       class="w-full rounded-full border border-slate-200 py-3 pl-11 pr-16 text-sm outline-none focus:ring-4 focus:ring-[#0E6B74]/10 focus:border-[#0E6B74]/50">
                                <button id="login_eye" type="button"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-500 hover:text-slate-700">
                                    Lihat
                                </button>
                            </div>

                            <div class="mt-2 text-right">
                                <a href="#" onclick="alert('Fitur lupa password belum dibuat.');return false;"
                                   class="text-xs text-[#0E6B74] hover:underline">
                                    Lupa kata sandi?
                                </a>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-5 w-full rounded-2xl bg-[#0E6B74] py-3 text-sm font-extrabold text-white hover:bg-[#0B5F67]">
                        Masuk
                    </button>

                    <div class="my-5 flex items-center gap-3 text-xs text-slate-400">
                        <div class="h-px flex-1 bg-slate-200"></div>
                        atau
                        <div class="h-px flex-1 bg-slate-200"></div>
                    </div>

                    <a href="{{ route('register') }}"
                       class="block w-full rounded-2xl border-2 border-[#0E6B74]/60 py-3 text-center text-sm font-extrabold text-[#0E6B74] hover:bg-[#0E6B74]/5">
                        Daftar Akun Baru
                    </a>
                </form>

            </div>
        </div>
    </section>

</div>

<script>
  window.addEventListener('DOMContentLoaded', () => {
    togglePass('login_eye','login_password');
  });
</script>

@endsection
