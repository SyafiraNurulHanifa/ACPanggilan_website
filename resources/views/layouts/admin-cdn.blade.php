<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ACPanggilan Admin - @yield('title')</title>

  {{-- Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>

  {{-- Config warna --}}
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: "#0F6A76",
          }
        }
      }
    }
  </script>

  {{-- Alpine.js (modal, preview image, tabs) --}}
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>[x-cloak]{display:none !important}</style>

  @stack('head')
</head>

<body class="bg-slate-50 text-slate-800">
  <div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-[280px] bg-brand text-white flex flex-col">
      <div class="px-6 py-6 border-b border-white/15">
        <div class="text-2xl font-extrabold tracking-tight">ACPanggilan</div>
        <div class="text-white/80 mt-1">Admin Panel</div>
      </div>

      @php
        $linkBase = "flex items-center gap-3 px-4 py-3 rounded-xl transition";
        $active = "bg-white/15 shadow-sm";
        $inactive = "hover:bg-white/10";
        $icon = "w-5 h-5";
      @endphp

      <nav class="px-3 py-4 flex-1 space-y-1">
        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="{{ $linkBase }} {{ request()->routeIs('admin.dashboard') ? $active : $inactive }}">
          <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none">
            <path d="M4 13h7V4H4v9Zm9 7h7V11h-7v9ZM4 20h7v-5H4v5Zm9-11h7V4h-7v5Z" fill="currentColor"/>
          </svg>
          <span class="font-medium">Dashboard</span>
        </a>

        {{-- Transaksi --}}
        <a href="{{ route('admin.transaksi.index') }}"
           class="{{ $linkBase }} {{ request()->routeIs('admin.transaksi.*') ? $active : $inactive }}">
          <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none">
            <path d="M7 7h14v10H7V7Z" stroke="currentColor" stroke-width="2"/>
            <path d="M3 10h4M3 14h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span class="font-medium">Transaksi</span>
        </a>

        {{-- Layanan --}}
        <a href="{{ route('admin.servis.index') }}"
           class="{{ $linkBase }} {{ request()->routeIs('admin.servis.*') ? $active : $inactive }}">
          <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none">
            <path d="M12 2 2 7l10 5 10-5-10-5Z" stroke="currentColor" stroke-width="2"/>
            <path d="M2 17l10 5 10-5" stroke="currentColor" stroke-width="2"/>
            <path d="M2 12l10 5 10-5" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span class="font-medium">Layanan</span>
        </a>

        {{-- Kategori --}}
        <a href="{{ route('admin.kategori.index') }}"
           class="{{ $linkBase }} {{ request()->routeIs('admin.kategori.*') ? $active : $inactive }}">
          <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none">
            <path d="M3 7h7v7H3V7Zm11 0h7v7h-7V7ZM3 17h7v4H3v-4Zm11 0h7v4h-7v-4Z" fill="currentColor"/>
          </svg>
          <span class="font-medium">Kategori</span>
        </a>

        {{-- Pengguna (SUPER ADMIN ONLY) --}}
        @if(auth()->check() && auth()->user()->role === 'super_admin')
          <a href="{{ route('admin.users.index') }}"
             class="{{ $linkBase }} {{ request()->routeIs('admin.users.*') ? $active : $inactive }}">
            <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2"/>
              <path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="2"/>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span class="font-medium">Pengguna</span>
          </a>
        @endif

        {{-- Laporan --}}
        <a href="{{ route('admin.laporan.index') }}"
           class="{{ $linkBase }} {{ request()->routeIs('admin.laporan.*') ? $active : $inactive }}">
          <svg class="{{ $icon }}" viewBox="0 0 24 24" fill="none">
            <path d="M4 19V5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M8 19V9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M12 19V12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M16 19V7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M20 19V10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
          </svg>
          <span class="font-medium">Laporan</span>
        </a>
      </nav>

      <div class="px-4 pb-5">
        <div class="rounded-2xl bg-white/10 p-4">
          <div class="text-sm text-white/80">Login sebagai</div>
          <div class="font-semibold">{{ auth()->user()->nama ?? 'Admin' }}</div>
          <div class="text-xs text-white/70 mt-0.5">
            {{ auth()->user()->role ?? '-' }}
          </div>

          <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button class="w-full rounded-xl bg-white text-brand font-semibold py-2 hover:opacity-90">
              Logout
            </button>
          </form>
        </div>
      </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 min-w-0 flex flex-col">
      {{-- TOPBAR --}}
      <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">
        <div class="min-w-0">
          <div class="text-sm text-slate-500 leading-none">Admin</div>
          <div class="font-semibold truncate">@yield('page_title', 'Dashboard')</div>
        </div>

        <div class="flex items-center gap-3">
          <div class="hidden sm:block text-right">
            <div class="text-sm font-semibold leading-none">{{ auth()->user()->nama ?? 'Admin' }}</div>
            <div class="text-xs text-slate-500">{{ auth()->user()->role ?? '-' }}</div>
          </div>
          <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center text-slate-700 text-sm font-semibold">
            {{ strtoupper(substr(auth()->user()->nama ?? 'A', 0, 1)) }}
          </div>
        </div>
      </header>

      <main class="flex-1 p-6 lg:p-8">
        @if(session('success'))
          <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            {{ session('success') }}
          </div>
        @endif
        @if(session('error'))
          <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
            {{ session('error') }}
          </div>
        @endif

        @if($errors->any())
          <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
            <div class="font-semibold mb-1">Ada error:</div>
            <ul class="list-disc pl-5 space-y-1">
              @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>

  </div>

  @stack('scripts')
</body>
</html>
