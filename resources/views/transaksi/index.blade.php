@extends('layouts.app')
@section('title','Riwayat Pesanan')

@section('content')
@php
  // nomor admin dari .env
  $adminWa = env('WHATSAPP_ADMIN_NUMBER', '62816659081');

  // status aktif/selesai (sesuaikan kalau statusmu beda)
  $aktifStatuses = ['pending','konfirmasi','diproses','proses','on_progress'];
  $selesaiStatuses = ['selesai','done','completed','finish'];

  $items = $transaksi->items();
  $aktif = array_filter($items, fn($t) => in_array(strtolower($t->status ?? ''), $aktifStatuses, true));
  $selesai = array_filter($items, fn($t) => in_array(strtolower($t->status ?? ''), $selesaiStatuses, true));
@endphp

{{-- HEADER --}}
<div class="flex items-center gap-3">
  <button type="button"
          onclick="history.back()"
          class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 bg-white text-[#0e5f69] hover:bg-slate-50">
    ←
  </button>

  <div>
    <div class="text-2xl font-extrabold text-[#0e5f69]">Riwayat Pesanan</div>
    <div class="text-sm text-slate-500">Pantau status & lihat detail pesananmu.</div>
  </div>
</div>

{{-- POPUP sukses/gagal checkout (opsi 2) --}}
@if(session('popup_success'))
  <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
    <div class="font-extrabold">Pesanan berhasil dibuat ✅</div>
    <div class="text-sm">Pesananmu sudah masuk ke daftar riwayat.</div>
  </div>
@endif

@if(session('popup_error'))
  <div class="mt-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
    <div class="font-extrabold">Gagal membuat pesanan ❌</div>
    <div class="text-sm">Silakan coba lagi.</div>
  </div>
@endif

<div class="mt-8 space-y-10">

  {{-- PESANAN AKTIF --}}
  <section>
    <div class="text-sm font-semibold text-slate-700">Pesanan Aktif</div>

    @if(empty($aktif))
      <div class="mt-4 rounded-[28px] border border-slate-200 bg-white p-10 text-center text-sm text-slate-500 shadow-sm">
        Belum ada pesanan aktif
      </div>
    @else
      <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
        @foreach($aktif as $t)
          @php
            $status = strtolower($t->status ?? 'pending');
            $badgeText = ucfirst($t->status ?? 'Pending');
            $badgeCls = "bg-slate-100 text-slate-700";
            if (in_array($status, ['pending'], true)) $badgeCls = "bg-amber-50 text-amber-700 border border-amber-200";
            if (in_array($status, ['konfirmasi'], true)) $badgeCls = "bg-sky-50 text-sky-700 border border-sky-200";
            if (in_array($status, ['diproses','proses','on_progress'], true)) $badgeCls = "bg-purple-50 text-purple-700 border border-purple-200";

            $detailArr = [];
            foreach($t->detail as $d){
              $detailArr[] = [
                'nama' => $d->servis->nama_layanan ?? '-',
                'qty'  => (int) $d->quantity,
                'harga'=> (float) ($d->harga_saat_transaksi ?? 0),
                'sub'  => (float) ($d->subtotal ?? 0),
              ];
            }
          @endphp

          <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-3">
              <div>
                <div class="text-lg font-extrabold text-slate-800">{{ $t->kode_invoice }}</div>
                <div class="mt-1 text-xs text-slate-500">Booking : {{ $t->tanggal_booking }}</div>
              </div>
              <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $badgeCls }}">
                {{ $badgeText }}
              </span>
            </div>

            <div class="mt-4 text-sm text-slate-600">
              @foreach($t->detail as $i => $d)
                @if($i < 2)
                  <div>{{ $d->servis->nama_layanan ?? '-' }} x{{ $d->quantity }}</div>
                @endif
              @endforeach
              @if(count($t->detail) > 2)
                <div class="text-xs text-slate-400">+{{ count($t->detail)-2 }} item lainnya</div>
              @endif
            </div>

            <div class="mt-5 flex items-center justify-between border-t pt-4">
              <div class="text-sm font-extrabold text-red-500">
                Total : Rp{{ number_format((float)$t->total_harga,0,',','.') }}
              </div>

              <button type="button"
                class="inline-flex items-center gap-2 text-sm font-extrabold text-sky-600 hover:text-sky-700"
                data-open-detail="1"
                data-invoice="{{ $t->kode_invoice }}"
                data-date="{{ $t->tanggal_booking }}"
                data-status="{{ $badgeText }}"
                data-total="{{ (float)$t->total_harga }}"
                data-alamat="{{ $t->alamat_pengerjaan }}"
                data-catatan="{{ $t->catatan_customer }}"
                data-items='@json($detailArr)'>
                <span>Detail</span>
                <span class="text-base">👁</span>
              </button>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  {{-- RIWAYAT PESANAN SELESAI --}}
  <section>
    <div class="text-sm font-semibold text-slate-700">Riwayat Pesanan Selesai</div>

    @if(empty($selesai))
      <div class="mt-4 rounded-[28px] border border-slate-200 bg-white p-10 text-center text-sm text-slate-500 shadow-sm">
        Belum ada riwayat pesanan
      </div>
    @else
      <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
        @foreach($selesai as $t)
          @php
            $detailArr = [];
            foreach($t->detail as $d){
              $detailArr[] = [
                'nama' => $d->servis->nama_layanan ?? '-',
                'qty'  => (int) $d->quantity,
                'harga'=> (float) ($d->harga_saat_transaksi ?? 0),
                'sub'  => (float) ($d->subtotal ?? 0),
              ];
            }
          @endphp

          <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-3">
              <div>
                <div class="text-lg font-extrabold text-slate-800">{{ $t->kode_invoice }}</div>
                <div class="mt-1 text-xs text-slate-500">Booking : {{ $t->tanggal_booking }}</div>
              </div>
              <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700">
                Selesai
              </span>
            </div>

            <div class="mt-5 flex items-center justify-between border-t pt-4">
              <div class="text-sm font-extrabold text-red-500">
                Total : Rp{{ number_format((float)$t->total_harga,0,',','.') }}
              </div>

              <button type="button"
                class="inline-flex items-center gap-2 text-sm font-extrabold text-sky-600 hover:text-sky-700"
                data-open-detail="1"
                data-invoice="{{ $t->kode_invoice }}"
                data-date="{{ $t->tanggal_booking }}"
                data-status="Selesai"
                data-total="{{ (float)$t->total_harga }}"
                data-alamat="{{ $t->alamat_pengerjaan }}"
                data-catatan="{{ $t->catatan_customer }}"
                data-items='@json($detailArr)'>
                <span>Detail</span>
                <span class="text-base">👁</span>
              </button>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  {{-- Pagination tetap --}}
  <div class="pt-2">
    {{ $transaksi->links() }}
  </div>
</div>

{{-- MODAL DETAIL --}}
<div id="detailModal" class="fixed inset-0 z-[99999] hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-2xl overflow-hidden rounded-[28px] bg-white shadow-2xl border border-slate-200">
    <div class="flex items-start justify-between gap-3 p-6 border-b">
      <div>
        <div class="text-lg font-extrabold text-[#0e5f69]" id="mInvoice">INV-XXXX</div>
        <div class="mt-1 text-xs text-slate-500" id="mMeta">Booking: - • Status: -</div>
      </div>
      <button type="button" id="closeModal"
              class="grid h-10 w-10 place-items-center rounded-full border border-slate-200 text-slate-700 hover:bg-slate-50">
        ✕
      </button>
    </div>

    <div class="p-6 space-y-5">
      <div class="rounded-2xl bg-slate-50 p-4">
        <div class="text-xs font-semibold text-slate-600">Alamat Pengerjaan</div>
        <div class="mt-1 text-sm font-semibold text-slate-800" id="mAlamat">-</div>
        <div class="mt-3 text-xs font-semibold text-slate-600">Catatan Customer</div>
        <div class="mt-1 text-sm text-slate-700" id="mCatatan">-</div>
      </div>

      <div>
        <div class="text-sm font-extrabold text-slate-800">Detail Layanan</div>
        <div class="mt-3 space-y-2" id="mItems"></div>
      </div>

      <div class="flex items-center justify-between rounded-2xl border p-4">
        <div class="text-sm font-extrabold text-slate-800">Total</div>
        <div class="text-sm font-extrabold text-red-500" id="mTotal">Rp0</div>
      </div>

      <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
        <a id="waLink"
           href="#"
           target="_blank"
           class="inline-flex items-center justify-center rounded-full bg-[#0e5f69] px-6 py-3 text-sm font-extrabold text-white hover:opacity-95">
          Kirim Invoice ke WhatsApp
        </a>
        <button type="button" id="closeModal2"
                class="inline-flex items-center justify-center rounded-full border-2 border-[#0e5f69] px-6 py-3 text-sm font-extrabold text-[#0e5f69] hover:bg-[#0e5f69]/10">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const modal = document.getElementById('detailModal');
  const close1 = document.getElementById('closeModal');
  const close2 = document.getElementById('closeModal2');

  const mInvoice = document.getElementById('mInvoice');
  const mMeta = document.getElementById('mMeta');
  const mAlamat = document.getElementById('mAlamat');
  const mCatatan = document.getElementById('mCatatan');
  const mItems = document.getElementById('mItems');
  const mTotal = document.getElementById('mTotal');
  const waLink = document.getElementById('waLink');

  const adminWa = @json($adminWa);

  const rupiah = (n) => {
    try { return new Intl.NumberFormat('id-ID').format(n); }
    catch { return String(n); }
  };

  function openModal(btn) {
    const invoice = btn.dataset.invoice || '-';
    const date = btn.dataset.date || '-';
    const status = btn.dataset.status || '-';
    const total = parseFloat(btn.dataset.total || '0') || 0;
    const alamat = btn.dataset.alamat || '-';
    const catatan = (btn.dataset.catatan && btn.dataset.catatan.trim() !== '') ? btn.dataset.catatan : '-';

    let items = [];
    try { items = JSON.parse(btn.dataset.items || '[]'); } catch(e) {}

    mInvoice.textContent = invoice;
    mMeta.textContent = `Booking: ${date} • Status: ${status}`;
    mAlamat.textContent = alamat;
    mCatatan.textContent = catatan;
    mTotal.textContent = 'Rp' + rupiah(total);

    mItems.innerHTML = '';
    if (!items.length) {
      mItems.innerHTML = `<div class="text-sm text-slate-500">Tidak ada detail item.</div>`;
    } else {
      items.forEach((it) => {
        const nama = it.nama || '-';
        const qty = parseInt(it.qty || 0) || 0;
        const harga = parseFloat(it.harga || 0) || 0;
        const sub = parseFloat(it.sub || (harga * qty)) || 0;

        const row = document.createElement('div');
        row.className = "flex items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4";
        row.innerHTML = `
          <div>
            <div class="text-sm font-extrabold text-slate-800">${nama}</div>
            <div class="mt-1 text-xs text-slate-500">${qty} x Rp${rupiah(harga)}</div>
          </div>
          <div class="text-sm font-extrabold text-slate-800">Rp${rupiah(sub)}</div>
        `;
        mItems.appendChild(row);
      });
    }

    // Template pesan WA (customer tinggal klik send)
    // Kamu bisa edit text ini sesuka kamu
    const lines = [];
    lines.push(`Halo Admin ACPanggilan, saya ingin konfirmasi pesanan.`);
    lines.push(``);
    lines.push(`Invoice: ${invoice}`);
    lines.push(`Tanggal Booking: ${date}`);
    lines.push(`Status: ${status}`);
    lines.push(`Alamat: ${alamat}`);
    lines.push(`Catatan: ${catatan}`);
    lines.push(``);
    lines.push(`Detail Layanan:`);
    items.forEach((it, idx) => {
      const nama = it.nama || '-';
      const qty = parseInt(it.qty || 0) || 0;
      const sub = parseFloat(it.sub || 0) || 0;
      lines.push(`${idx+1}. ${nama} x${qty} = Rp${rupiah(sub)}`);
    });
    lines.push(``);
    lines.push(`Total: Rp${rupiah(total)}`);
    lines.push(``);
    lines.push(`Terima kasih.`);

    const text = encodeURIComponent(lines.join('\n'));
    waLink.href = `https://wa.me/${adminWa}?text=${text}`;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  document.querySelectorAll('[data-open-detail="1"]').forEach(btn => {
    btn.addEventListener('click', () => openModal(btn));
  });

  close1?.addEventListener('click', closeModal);
  close2?.addEventListener('click', closeModal);

  // klik area gelap untuk tutup
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  // ESC untuk tutup
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });
})();
</script>
@endsection
