{{-- resources/views/servis/_detail_modal.blade.php --}}
{{-- Upgrade: animasi masuk/keluar, backdrop blur, lebih “figma-like” tanpa ubah pallete warna --}}

<style>
  /* Animations */
  #detailModal[data-open="true"] .dm-dialog{
    animation: dmPop .22s ease-out both;
  }
  #detailModal[data-open="false"] .dm-dialog{
    animation: dmPopOut .18s ease-in both;
  }
  @keyframes dmPop{
    from{ opacity:0; transform:translateY(14px) scale(.98); }
    to{ opacity:1; transform:translateY(0) scale(1); }
  }
  @keyframes dmPopOut{
    from{ opacity:1; transform:translateY(0) scale(1); }
    to{ opacity:0; transform:translateY(10px) scale(.985); }
  }
</style>

<div id="detailModal"
     data-open="false"
     class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/40 backdrop-blur-[2px] p-4">

  {{-- DIALOG --}}
  <div class="dm-dialog w-full max-w-3xl overflow-hidden rounded-[28px] border-4 border-[#0e5f69] bg-white shadow-2xl">

    {{-- HEADER --}}
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
      <div class="flex items-center gap-3">
        <div class="grid h-10 w-10 place-items-center rounded-2xl bg-[#0e5f69]/10 text-[#0e5f69]">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2Zm-1 15-5-5 1.41-1.41L11 14.17l5.59-5.58L18 10Z"/>
          </svg>
        </div>
        <div>
          <div class="text-lg font-extrabold text-[#0e5f69] leading-tight">Detail Layanan</div>
          <div class="text-xs font-semibold text-slate-500">Atur jumlah & tambah ke keranjang</div>
        </div>
      </div>

      <button type="button"
              data-modal-close
              class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 active:scale-[0.98]">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
          <path d="M18.3 5.71 12 12l6.3 6.29-1.41 1.42L10.59 13.4 4.29 19.71 2.88 18.29 9.17 12 2.88 5.71 4.29 4.29l6.3 6.3 6.29-6.3 1.42 1.42Z"/>
        </svg>
      </button>
    </div>

    {{-- BODY --}}
    <div class="grid grid-cols-1 md:grid-cols-2">

      {{-- IMAGE --}}
      <div class="relative bg-slate-200">
        <img id="dmImage"
             src=""
             alt="Gambar layanan"
             class="hidden h-[290px] w-full object-cover md:h-full"
             onerror="this.style.display='none';">

        <div id="dmImageFallback" class="grid h-[290px] w-full place-items-center md:h-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-slate-500" viewBox="0 0 24 24" fill="currentColor">
            <path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2ZM5 5h14v10.59l-2.3-2.3a1 1 0 0 0-1.4 0l-2.3 2.3-3.3-3.3a1 1 0 0 0-1.4 0L5 15.59Z"/>
          </svg>
        </div>

        {{-- badge kategori (di gambar) --}}
        <div class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-extrabold text-[#0e5f69] shadow-sm">
          <span id="dmKategoriBadge">Kategori</span>
        </div>
      </div>

      {{-- CONTENT --}}
      <div class="px-6 py-6">
        <div id="dmKategori" class="text-sm font-semibold text-[#0e5f69]/80">Kategori</div>
        <div id="dmNama" class="mt-1 text-2xl font-extrabold text-[#0e5f69] leading-tight">
          Nama Layanan
        </div>

        {{-- Deskripsi dibikin scroll kalau panjang --}}
        <div class="mt-4 max-h-24 overflow-auto pr-1 text-sm leading-6 text-slate-700">
          <p id="dmDeskripsi">Deskripsi layanan akan tampil di sini.</p>
        </div>

        <div class="mt-4 flex items-end justify-between gap-4">
          <div>
            <div class="text-xs font-semibold text-slate-500">Harga</div>
            <div id="dmHarga" class="text-lg font-extrabold text-red-500">Rp0</div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white px-4 py-2">
            <div class="text-[11px] font-semibold text-slate-500">Estimasi</div>
            <div class="text-xs font-extrabold text-[#0e5f69]">± 45 menit</div>
          </div>
        </div>

        {{-- QTY + SUBTOTAL --}}
        <div class="mt-6 rounded-2xl border border-slate-100 bg-slate-50 p-4">
          <div class="flex items-center justify-between gap-3">
            <div class="text-sm font-extrabold text-[#0e5f69]">Jumlah</div>

            <div class="flex items-center gap-2">
              <button type="button"
                      id="dmMinus"
                      class="grid h-9 w-9 place-items-center rounded-xl border border-slate-200 bg-white text-lg font-extrabold text-slate-700 hover:bg-slate-50 active:scale-[0.98]">
                −
              </button>

              <div id="dmQty" class="min-w-[44px] text-center text-sm font-extrabold text-slate-800">1</div>

              <button type="button"
                      id="dmPlus"
                      class="grid h-9 w-9 place-items-center rounded-xl border border-slate-200 bg-white text-lg font-extrabold text-slate-700 hover:bg-slate-50 active:scale-[0.98]">
                +
              </button>
            </div>
          </div>

          <div class="mt-4 flex items-center justify-between rounded-full bg-[#0e5f69] px-6 py-3 text-white">
            <div class="text-sm font-extrabold">Subtotal :</div>
            <div id="dmSubtotal" class="text-sm font-extrabold">Rp0</div>
          </div>
        </div>

        {{-- ACTIONS --}}
        <div class="mt-5 grid grid-cols-1 gap-3 md:grid-cols-2">
          @auth
            <form id="dmAddForm" method="POST" action="#">
              @csrf
              <input type="hidden" name="quantity" id="dmQtyInput" value="1">

              <button type="submit"
                      class="w-full rounded-full bg-[#0e5f69] px-6 py-3 text-sm font-extrabold text-white shadow-sm hover:opacity-95 active:scale-[0.99]">
                Tambah ke Keranjang
              </button>
            </form>
          @else
            {{-- tetap ada id form & qtyInput biar script aman --}}
            <form id="dmAddForm" method="GET" action="{{ route('login') }}">
              <input type="hidden" id="dmQtyInput" value="1">

              <button type="submit"
                      class="w-full rounded-full bg-[#0e5f69] px-6 py-3 text-sm font-extrabold text-white shadow-sm hover:opacity-95 active:scale-[0.99]">
                Login untuk Tambah
              </button>
            </form>
          @endauth

          <button type="button"
                  data-modal-close
                  class="w-full rounded-full border-2 border-[#0e5f69] px-6 py-3 text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10 active:scale-[0.99]">
            Batal
          </button>
        </div>

        <div class="mt-4 text-center text-[11px] font-semibold text-slate-500">
          Dengan menekan “Tambah ke Keranjang”, kamu setuju untuk melanjutkan pemesanan.
        </div>
      </div>
    </div>
  </div>
</div>

<script>
/**
 * OPTIONAL helper:
 * Agar animasi close jalan halus (kalau kamu mau),
 * panggil window.dmCloseModal() dari script utama saat close.
 *
 * Tapi kalau script kamu sekarang langsung toggle class hidden,
 * ini tetap aman (tidak bikin error).
 */
window.dmCloseModal = function(){
  const modal = document.getElementById('detailModal');
  if (!modal) return;

  modal.dataset.open = "false";
  // tunggu animasi keluar selesai
  setTimeout(() => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  }, 180);
}
</script>
