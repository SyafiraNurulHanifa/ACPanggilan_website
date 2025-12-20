{{-- MODAL DETAIL PESANAN + WHATSAPP --}}
<div id="detailModal" class="fixed inset-0 z-[99999] hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-2xl overflow-hidden rounded-[28px] bg-white shadow-2xl border border-slate-200">

    {{-- HEADER --}}
    <div class="flex items-start justify-between gap-3 p-6 border-b">
      <div>
        <div class="text-lg font-extrabold text-[#0e5f69]" id="mInvoice">INV-XXXX</div>
        <div class="mt-1 text-xs text-slate-500" id="mMeta">Booking: - • Status: -</div>
      </div>
      <button type="button" onclick="closeModal()"
        class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 hover:bg-slate-50">
        ✕
      </button>
    </div>

    {{-- BODY --}}
    <div class="p-6 space-y-5">

      <div class="rounded-2xl bg-slate-50 p-4">
        <div class="text-xs font-semibold text-slate-600">Alamat Pengerjaan</div>
        <div class="mt-1 text-sm font-semibold" id="mAlamat">-</div>

        <div class="mt-3 text-xs font-semibold text-slate-600">Catatan Customer</div>
        <div class="mt-1 text-sm" id="mCatatan">-</div>
      </div>

      <div>
        <div class="text-sm font-extrabold">Detail Layanan</div>
        <div class="mt-3 space-y-2" id="mItems"></div>
      </div>

      <div class="flex items-center justify-between rounded-2xl border p-4">
        <div class="font-extrabold">Total</div>
        <div class="font-extrabold text-red-500" id="mTotal">Rp0</div>
      </div>

      <div class="flex flex-col sm:flex-row gap-3 justify-end">
        <a id="waLink" target="_blank"
           class="rounded-full bg-[#0e5f69] px-6 py-3 text-white font-extrabold text-sm hover:opacity-90">
          Kirim Invoice ke WhatsApp
        </a>

        <button type="button" onclick="closeModal()"
          class="rounded-full border-2 border-[#0e5f69] px-6 py-3 font-extrabold text-sm text-[#0e5f69]">
          Tutup
        </button>
      </div>

    </div>
  </div>
</div>
