@extends('layouts.admin-cdn')
@section('title','Kelola Kategori')
@section('page_title','Kelola Kategori')

@section('content')
<div class="mb-6">
  <div class="text-2xl font-semibold">Kelola Kategori</div>
  <div class="text-sm text-slate-500">Manajemen kategori layanan</div>
</div>

<div
  x-data="{
    open:false,
    openModal() {
      this.open = true;
      this.$nextTick(() => {
        const el = document.getElementById('namaKategoriInput');
        if (el) el.focus();
      });
    },
    closeModal() { this.open = false; }
  }"
  class="space-y-4"
>
  {{-- Toolbar --}}
  <div class="flex flex-col sm:flex-row sm:items-center gap-3">
    <form method="GET" class="flex-1">
      <div class="relative">
        <input name="q" value="{{ $q ?? '' }}"
               class="w-full rounded-full border border-slate-200 bg-white px-5 py-3 pr-12 outline-none focus:ring-2 focus:ring-teal-200"
               placeholder="Cari kategori..." />
        <button class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full px-3 py-2 text-slate-500 hover:bg-slate-50"
                title="Cari">
          🔎
        </button>
      </div>
    </form>

    <button @click="openModal()"
            class="rounded-full bg-brand px-5 py-3 text-white hover:opacity-90">
      + Tambah Kategori
    </button>
  </div>

  {{-- Table --}}
  <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <div class="px-4 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
      <div class="font-semibold">Daftar Kategori</div>
      <div class="text-xs text-slate-500">
        Total: {{ $kategori->total() }} data
      </div>
    </div>

    <table class="w-full text-sm">
      <thead class="bg-brand text-white">
      <tr>
        <th class="px-4 py-3 text-left">Nama Kategori</th>
        <th class="px-4 py-3 text-left">Jumlah Layanan</th>
        <th class="px-4 py-3 text-left">Created At</th>
        <th class="px-4 py-3 text-left w-44">Aksi</th>
      </tr>
      </thead>

      <tbody class="divide-y divide-slate-100">
      @forelse($kategori as $k)
        <tr class="hover:bg-slate-50">
          <td class="px-4 py-3">
            <div class="font-medium">{{ $k->nama_kategori }}</div>
            <div class="text-xs text-slate-500">ID: {{ $k->id_kategori }}</div>
          </td>

          <td class="px-4 py-3">
            @php $count = (int)($k->servis_count ?? 0); @endphp
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs
                         {{ $count > 0 ? 'bg-teal-50 text-brand border border-teal-100' : 'bg-slate-50 text-slate-600 border border-slate-200' }}">
              {{ $count }} layanan
            </span>
          </td>

          <td class="px-4 py-3 text-slate-500">
            {{ optional($k->created_at)->format('d/m/Y') ?? '-' }}
          </td>

          <td class="px-4 py-3">
            <div class="flex items-center gap-3">
              <a class="text-brand hover:underline" href="{{ route('admin.kategori.edit', $k->id_kategori) }}">
                Edit
              </a>

              <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus kategori ini?')">
                @csrf
                @method('DELETE')
                <button class="text-rose-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="px-4 py-14 text-center">
            <div class="text-slate-500 font-medium">Belum ada kategori.</div>
            <div class="text-xs text-slate-400 mt-1">Klik “Tambah Kategori” untuk membuat kategori pertama.</div>
          </td>
        </tr>
      @endforelse
      </tbody>
    </table>
  </div>

  {{ $kategori->links() }}

  {{-- MODAL TAMBAH --}}
  <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
    <div @click.outside="closeModal()"
         class="w-full max-w-xl rounded-2xl bg-white p-6 shadow-lg">
      <div class="flex items-start justify-between gap-4">
        <div>
          <div class="text-xl font-semibold">Tambah Kategori</div>
          <div class="text-sm text-slate-500">Masukkan nama kategori layanan</div>
        </div>

        <button type="button" @click="closeModal()"
                class="rounded-full border border-slate-200 px-4 py-2 hover:bg-slate-50">
          ✕
        </button>
      </div>

      <form class="mt-5 space-y-4"
            action="{{ route('admin.kategori.store') }}"
            method="POST">
        @csrf

        <div>
          <label class="text-sm font-medium">Nama Kategori</label>
          <input id="namaKategoriInput"
                 name="nama_kategori"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                 placeholder="Contoh: Cuci AC"
                 required />
          <div class="mt-1 text-xs text-slate-500">Maksimal 100 karakter (disarankan singkat).</div>
        </div>

        <div class="flex justify-end gap-3 pt-2">
          <button type="button" @click="closeModal()"
                  class="rounded-full border border-slate-200 px-6 py-2.5 hover:bg-slate-50">
            Batal
          </button>

          <button class="rounded-full bg-brand px-6 py-2.5 text-white hover:opacity-90">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
