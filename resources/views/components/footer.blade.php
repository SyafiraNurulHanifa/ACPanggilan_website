<footer class="bg-[#0e5f69] text-white">
  <div class="mx-auto w-[92%] max-w-[1200px] py-10">

    {{-- MAIN FOOTER CONTENT --}}
    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">

      {{-- Brand --}}
      <div>
        <div class="text-lg font-extrabold">ACPanggilan</div>
        <p class="mt-3 text-sm leading-6 text-white/90">
          Menyediakan layanan teknisi AC profesional untuk rumah dan kantor anda
        </p>
      </div>

      {{-- Kontak --}}
      <div>
        <div class="text-lg font-extrabold">Kontak</div>
        <p class="mt-3 text-sm text-white/90">📞 0816-6590-81</p>
        <p class="mt-1 text-sm text-white/90">📍 Jalan Diponegoro No.81, Ponorogo</p>
      </div>

      {{-- Quick Links --}}
      <div>
        <div class="text-lg font-extrabold">Quick Links</div>

        <a href="{{ route('servis.index') }}"
           class="mt-3 block text-sm text-white/90 hover:text-white">
          Layanan
        </a>

        @auth
          <a href="{{ route('transaksi.index') }}"
             class="mt-1 block text-sm text-white/90 hover:text-white">
            Riwayat
          </a>
        @endauth

        <a href="{{ route('login') }}"
           class="mt-1 block text-sm text-white/90 hover:text-white">
          Login Admin
        </a>
      </div>

    </div>

    {{-- COPYRIGHT --}}
    <div class="mt-10 border-t border-white/20 pt-4 text-center text-xs text-white/70">
      © {{ date('Y') }} ACPanggilan. All rights reserved.
    </div>

  </div>
</footer>
