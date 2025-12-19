<header id="siteHeader"
  class="sticky top-0 z-50 border-b border-slate-100 bg-white/80 backdrop-blur-xl transition-all duration-300">
  @php
    use App\Models\CartItem;

    $role = auth()->check() ? (auth()->user()->role ?? '') : '';

    // ===== Active route helpers =====
    $isLanding = request()->routeIs('landing') || request()->routeIs('home');
    $isLayanan = request()->routeIs('servis.index') || request()->routeIs('servis.show');

    $isRiwayat = request()->routeIs('transaksi.index'); // customer riwayat
    $isCart    = request()->routeIs('cart.index') || request()->routeIs('checkout');

    // admin
    $isAdminDashboard = request()->routeIs('admin.dashboard');
    $isAdminKategori  = request()->routeIs('admin.kategori.*');
    $isAdminServis    = request()->routeIs('admin.servis.*');
    $isAdminTransaksi = request()->routeIs('admin.transaksi.*');
    $isAdminUsers     = request()->routeIs('admin.users.*');

    // ===== Cart badge (TOTAL QTY) - DB based, per-user =====
    $cartCount = 0;
    if (auth()->check() && ($role === 'customer')) {
      $cartCount = \App\Models\CartItem::where('id_users', auth()->user()->id_users)->sum('quantity') ?? 0;
    }
  @endphp

  {{-- Top accent line (modern touch) --}}
  <div class="h-[3px] w-full bg-gradient-to-r from-[#0e5f69]/0 via-[#0e5f69]/40 to-[#0e5f69]/0"></div>

  <div class="mx-auto max-w-[1280px] px-5 md:px-8">
    <div class="flex h-16 items-center justify-between">

      {{-- LEFT : LOGO --}}
      <a href="{{ route('landing') }}" class="group flex items-center gap-3">
        <div class="h-9 w-9 overflow-hidden rounded-full border border-slate-200 bg-white shadow-sm transition group-hover:shadow-md">
          <img src="{{ asset('images/logo.png') }}"
               alt="ACPanggilan"
               class="h-full w-full object-contain"
               onerror="this.style.display='none';">
        </div>

        <div class="leading-tight">
          <div id="brandText" class="text-lg font-extrabold tracking-wide text-[#0e5f69] transition-colors duration-300">
            ACPanggilan
          </div>
          <div id="brandSub" class="text-[11px] font-semibold text-slate-500 transition-colors duration-300 -mt-0.5">
            Layanan AC Profesional
          </div>
        </div>
      </a>

      {{-- RIGHT : Desktop --}}
      <div class="hidden items-center gap-6 md:flex">

        {{-- MENU (role-based) --}}
        <nav class="flex items-center gap-1">
          @php
            // base link class (desktop)
            $base = "navLink inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold transition";
            $idle = "text-[#0e5f69]/80 hover:bg-[#0e5f69]/10 hover:text-[#0e5f69]";
            $active = "bg-[#0e5f69]/10 text-[#0e5f69] font-extrabold";
          @endphp

          {{-- CUSTOMER --}}
          @if($role === 'customer')
            <a href="{{ route('landing') }}" class="{{ $base }} {{ $isLanding ? $active : $idle }}">Home</a>
            <a href="{{ route('servis.index') }}" class="{{ $base }} {{ $isLayanan ? $active : $idle }}">Layanan Kami</a>
            <a href="{{ route('transaksi.index') }}" class="{{ $base }} {{ $isRiwayat ? $active : $idle }}">Riwayat</a>

          {{-- ADMIN / SUPER_ADMIN --}}
          @elseif($role === 'admin' || $role === 'super_admin')
            <a href="{{ route('admin.dashboard') }}" class="{{ $base }} {{ $isAdminDashboard ? $active : $idle }}">Dashboard</a>
            <a href="{{ route('admin.kategori.index') }}" class="{{ $base }} {{ $isAdminKategori ? $active : $idle }}">Kategori</a>
            <a href="{{ route('admin.servis.index') }}" class="{{ $base }} {{ $isAdminServis ? $active : $idle }}">Servis</a>
            <a href="{{ route('admin.transaksi.index') }}" class="{{ $base }} {{ $isAdminTransaksi ? $active : $idle }}">Transaksi</a>
            @if($role === 'super_admin')
              <a href="{{ route('admin.users.index') }}" class="{{ $base }} {{ $isAdminUsers ? $active : $idle }}">Users</a>
            @endif

          {{-- GUEST / OTHER ROLE --}}
          @else
            <a href="{{ route('landing') }}" class="{{ $base }} {{ $isLanding ? $active : $idle }}">Home</a>
            <a href="{{ route('servis.index') }}" class="{{ $base }} {{ $isLayanan ? $active : $idle }}">Layanan</a>
          @endif
        </nav>

        {{-- ACTIONS (auth/cart/login) --}}
        @guest
          <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center rounded-full border-2 border-[#0e5f69] px-5 py-2 text-sm font-semibold text-[#0e5f69] hover:bg-[#0e5f69]/10 transition">
              Masuk
            </a>
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center rounded-full bg-[#0e5f69] px-5 py-2 text-sm font-semibold text-white hover:opacity-90 shadow-sm hover:shadow-md transition">
              Daftar
            </a>
          </div>
        @else
          <div class="flex items-center gap-3">

            {{-- Cart only for customer --}}
            @if($role === 'customer')
              <a href="{{ route('cart.index') }}"
                 class="relative rounded-full border border-[#0e5f69] p-2 text-[#0e5f69] hover:bg-[#0e5f69]/10 transition {{ $isCart ? 'bg-[#0e5f69]/10' : '' }}"
                 title="Keranjang">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm10 0a2 2 0 1 0 .001 4A2 2 0 0 0 17 18ZM6.2 6h13.45l-1.35 6.1a2 2 0 0 1-1.96 1.6H8.1L7.7 16h10.8v2H7a2 2 0 0 1-1.96-2.4L6.2 6Zm-.7-2L4 2H1V0h4.6l1.2 4H22v2H5.5Z"/>
                </svg>

                @if($cartCount > 0)
                  <span class="absolute -right-2 -top-2 grid h-5 min-w-[20px] place-items-center rounded-full bg-red-500 px-1 text-[11px] font-extrabold text-white">
                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                  </span>
                @endif
              </a>
            @endif

            <span id="userText" class="text-sm font-semibold text-[#0e5f69] transition-colors duration-300">
              {{ auth()->user()->nama ?? auth()->user()->name ?? 'User' }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button id="logoutBtn" type="submit"
                      class="rounded-full border border-red-500 px-4 py-2 text-xs font-bold text-red-500 hover:bg-red-50 transition">
                Logout
              </button>
            </form>
          </div>
        @endguest
      </div>

      {{-- Mobile Right --}}
      <div class="flex items-center gap-3 md:hidden">
        @auth
          @if($role === 'customer')
            <a href="{{ route('cart.index') }}"
               class="relative rounded-full border border-[#0e5f69] p-2 text-[#0e5f69] hover:bg-[#0e5f69]/10 transition"
               title="Keranjang">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 18a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm10 0a2 2 0 1 0 .001 4A2 2 0 0 0 17 18ZM6.2 6h13.45l-1.35 6.1a2 2 0 0 1-1.96 1.6H8.1L7.7 16h10.8v2H7a2 2 0 0 1-1.96-2.4L6.2 6Zm-.7-2L4 2H1V0h4.6l1.2 4H22v2H5.5Z"/>
              </svg>

              @if($cartCount > 0)
                <span class="absolute -right-2 -top-2 grid h-5 min-w-[20px] place-items-center rounded-full bg-red-500 px-1 text-[11px] font-extrabold text-white">
                  {{ $cartCount > 99 ? '99+' : $cartCount }}
                </span>
              @endif
            </a>
          @endif
        @endauth

        <button id="navToggle"
                class="rounded-full border border-slate-200 bg-white/60 p-2 text-[#0e5f69] hover:bg-slate-50 transition"
                aria-expanded="false"
                aria-controls="mobileMenu"
                type="button">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
            <path d="M3 6h18v2H3V6Zm0 5h18v2H3v-2Zm0 5h18v2H3v-2Z"/>
          </svg>
        </button>
      </div>
    </div>

    {{-- Mobile Menu Panel --}}
    <div id="mobileMenu" class="hidden md:hidden pb-4">
      <div id="mobilePanel" class="mt-3 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm transition-colors duration-300">
        <div class="grid gap-2">

          @if($role === 'customer')
            <a href="{{ route('landing') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isLanding ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Home
            </a>
            <a href="{{ route('servis.index') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isLayanan ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Layanan Kami
            </a>
            <a href="{{ route('transaksi.index') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isRiwayat ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Riwayat
            </a>

          @elseif($role === 'admin' || $role === 'super_admin')
            <a href="{{ route('admin.dashboard') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isAdminDashboard ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Dashboard Admin
            </a>
            <a href="{{ route('admin.kategori.index') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isAdminKategori ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Kategori
            </a>
            <a href="{{ route('admin.servis.index') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isAdminServis ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Servis
            </a>
            <a href="{{ route('admin.transaksi.index') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isAdminTransaksi ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Transaksi
            </a>
            @if($role === 'super_admin')
              <a href="{{ route('admin.users.index') }}"
                 class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isAdminUsers ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
                Users
              </a>
            @endif
          @else
            <a href="{{ route('landing') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isLanding ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Home
            </a>
            <a href="{{ route('servis.index') }}"
               class="rounded-xl px-4 py-3 text-sm font-semibold {{ $isLayanan ? 'bg-[#0e5f69] text-white' : 'text-[#0e5f69] hover:bg-slate-50' }}">
              Layanan
            </a>
          @endif
        </div>

        <div class="my-3 border-t border-slate-100"></div>

        @guest
          <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('login') }}"
               class="rounded-xl border-2 border-[#0e5f69] px-4 py-3 text-center text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10">
              Masuk
            </a>
            <a href="{{ route('register') }}"
               class="rounded-xl bg-[#0e5f69] px-4 py-3 text-center text-sm font-extrabold text-white hover:opacity-90">
              Daftar
            </a>
          </div>
        @else
          <div class="flex items-center justify-between gap-3">
            <div id="mobileUserText" class="text-sm font-semibold text-[#0e5f69] transition-colors duration-300">
              {{ auth()->user()->nama ?? auth()->user()->name ?? 'User' }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit"
                      class="rounded-xl border border-red-500 px-4 py-2 text-xs font-extrabold text-red-500 hover:bg-red-50">
                Logout
              </button>
            </form>
          </div>
        @endguest
      </div>
    </div>
  </div>

  <script>
    (function () {
      // Mobile toggle
      const btn = document.getElementById('navToggle');
      const menu = document.getElementById('mobileMenu');
      if (btn && menu) {
        btn.addEventListener('click', function () {
          const isOpen = !menu.classList.contains('hidden');
          menu.classList.toggle('hidden');
          btn.setAttribute('aria-expanded', String(!isOpen));
        });

        menu.addEventListener('click', function (e) {
          const a = e.target.closest('a');
          if (!a) return;
          menu.classList.add('hidden');
          btn.setAttribute('aria-expanded', 'false');
        });
      }

      // Scroll style: change background color (keep palette)
      const header = document.getElementById('siteHeader');
      const brandText = document.getElementById('brandText');
      const brandSub = document.getElementById('brandSub');
      const userText = document.getElementById('userText');
      const mobileUserText = document.getElementById('mobileUserText');
      const mobilePanel = document.getElementById('mobilePanel');

      const setScrolled = (scrolled) => {
        if (!header) return;

        if (scrolled) {
          header.classList.remove('bg-white/80', 'border-slate-100');
          header.classList.add('bg-[#0e5f69]/95', 'border-white/10', 'shadow-lg');

          brandText && brandText.classList.remove('text-[#0e5f69]');
          brandText && brandText.classList.add('text-white');

          brandSub && brandSub.classList.remove('text-slate-500');
          brandSub && brandSub.classList.add('text-white/80');

          userText && userText.classList.remove('text-[#0e5f69]');
          userText && userText.classList.add('text-white');

          mobileUserText && mobileUserText.classList.remove('text-[#0e5f69]');
          mobileUserText && mobileUserText.classList.add('text-white');

          document.querySelectorAll('.navLink').forEach(a => {
            a.classList.add('text-white/90');
            a.classList.remove('text-[#0e5f69]/80', 'hover:text-[#0e5f69]', 'hover:bg-[#0e5f69]/10');
            a.classList.add('hover:bg-white/10', 'hover:text-white');
          });

          if (mobilePanel) {
            mobilePanel.classList.remove('bg-white', 'border-slate-100');
            mobilePanel.classList.add('bg-white/10', 'border-white/15');
          }
        } else {
          header.classList.add('bg-white/80', 'border-slate-100');
          header.classList.remove('bg-[#0e5f69]/95', 'border-white/10', 'shadow-lg');

          brandText && brandText.classList.add('text-[#0e5f69]');
          brandText && brandText.classList.remove('text-white');

          brandSub && brandSub.classList.add('text-slate-500');
          brandSub && brandSub.classList.remove('text-white/80');

          userText && userText.classList.add('text-[#0e5f69]');
          userText && userText.classList.remove('text-white');

          mobileUserText && mobileUserText.classList.add('text-[#0e5f69]');
          mobileUserText && mobileUserText.classList.remove('text-white');

          document.querySelectorAll('.navLink').forEach(a => {
            a.classList.remove('text-white/90', 'hover:bg-white/10', 'hover:text-white');
            a.classList.add('hover:bg-[#0e5f69]/10', 'hover:text-[#0e5f69]');
          });

          if (mobilePanel) {
            mobilePanel.classList.add('bg-white', 'border-slate-100');
            mobilePanel.classList.remove('bg-white/10', 'border-white/15');
          }
        }
      };

      const onScroll = () => setScrolled(window.scrollY > 8);
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    })();
  </script>
</header>
