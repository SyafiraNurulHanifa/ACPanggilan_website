@extends('layouts.admin-cdn')
@section('title','Kelola Layanan')
@section('page_title','Kelola Layanan & Jasa')

@section('content')
<div class="mb-6 flex items-start justify-between gap-4">
  <div>
    <div class="text-2xl font-semibold">Kelola Layanan & Jasa</div>
    <div class="text-sm text-slate-500">Manajemen layanan dan jasa AC</div>
  </div>

  <button x-data @click="$dispatch('open-add-servis')"
          class="rounded-full bg-brand px-5 py-3 text-white hover:opacity-90">
    + Tambah Layanan Baru
  </button>
</div>

<div class="space-y-4"
     x-data="{ addOpen:false }"
     @open-add-servis.window="addOpen=true">

  {{-- SEARCH --}}
  <form method="GET">
    <div class="relative">
      <input name="q" value="{{ $q ?? '' }}"
             class="w-full rounded-full border border-slate-200 bg-white px-5 py-3 pr-12 outline-none focus:ring-2 focus:ring-teal-200"
             placeholder="Cari layanan" />
      @if(!empty($kat))
        <input type="hidden" name="kat" value="{{ $kat }}">
      @endif
      <button class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full px-3 py-2 text-slate-500 hover:bg-slate-50">
        🔎
      </button>
    </div>
  </form>

  {{-- TABS KATEGORI --}}
  <div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.servis.index', array_filter(['q' => $q])) }}"
       class="rounded-full border px-4 py-2 text-sm {{ empty($kat) ? 'border-brand text-brand bg-teal-50' : 'border-slate-200 hover:bg-slate-50' }}">
      Semua
    </a>

    @foreach($kategori as $k)
      <a href="{{ route('admin.servis.index', array_filter(['q' => $q, 'kat' => $k->id_kategori])) }}"
         class="rounded-full border px-4 py-2 text-sm {{ (string)($kat ?? '') === (string)$k->id_kategori ? 'border-brand text-brand bg-teal-50' : 'border-slate-200 hover:bg-slate-50' }}">
        {{ $k->nama_kategori }}
      </a>
    @endforeach
  </div>

  {{-- TABLE --}}
  <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <table class="w-full text-sm">
      <thead class="bg-brand text-white">
      <tr>
        <th class="px-4 py-3 text-left w-20">Gambar</th>
        <th class="px-4 py-3 text-left">Nama Layanan</th>
        <th class="px-4 py-3 text-left">Kategori</th>
        <th class="px-4 py-3 text-left">Harga</th>
        <th class="px-4 py-3 text-left">Updated</th>
        <th class="px-4 py-3 text-left w-44">Aksi</th>
      </tr>
      </thead>

      <tbody class="divide-y divide-slate-100">
      @forelse($servis as $s)
        @php
          $thumb = !empty($s->image_url) ? asset('storage/'.$s->image_url) : '';
        @endphp

        <tr class="hover:bg-slate-50">
          <td class="px-4 py-3">
            <div class="h-12 w-12 rounded-xl border bg-slate-50 overflow-hidden flex items-center justify-center">
              @if($thumb)
                <img src="{{ $thumb }}" class="h-full w-full object-cover" alt="Gambar {{ $s->nama_layanan }}">
              @else
                <span class="text-[10px] text-slate-400">No Img</span>
              @endif
            </div>
          </td>

          <td class="px-4 py-3 font-medium">{{ $s->nama_layanan }}</td>
          <td class="px-4 py-3">{{ $s->kategori?->nama_kategori }}</td>
          <td class="px-4 py-3">Rp{{ number_format($s->harga,0,',','.') }}</td>
          <td class="px-4 py-3 text-slate-500">{{ optional($s->updated_at)->format('d/m/Y') }}</td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-3">
              <a class="text-brand hover:underline" href="{{ route('admin.servis.edit', $s->id_servis) }}">Edit</a>

              <form action="{{ route('admin.servis.destroy', $s->id_servis) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus layanan ini?')">
                @csrf
                @method('DELETE')
                <button class="text-rose-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada layanan.</td>
        </tr>
      @endforelse
      </tbody>
    </table>
  </div>

  {{ $servis->links() }}

  {{-- MODAL TAMBAH SERVIS --}}
  <div x-show="addOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
    <div @click.outside="addOpen=false"
         class="w-full max-w-3xl rounded-2xl bg-white p-6 shadow-lg"
         x-data="{
           preview: null,
           objectUrl: null,
           setPreview(e){
             const file = e.target.files?.[0];
             if(!file) return;
             if(this.objectUrl) URL.revokeObjectURL(this.objectUrl);
             this.objectUrl = URL.createObjectURL(file);
             this.preview = this.objectUrl;
           },
           resetPreview(){
             if(this.objectUrl) URL.revokeObjectURL(this.objectUrl);
             this.objectUrl = null;
             this.preview = null;
             const el = document.getElementById('addImageInput');
             if(el) el.value = '';
           }
         }">

      <div class="flex items-start justify-between gap-4">
        <div>
          <div class="text-xl font-semibold">Tambah Jasa Baru</div>
          <div class="text-sm text-slate-500">Isi data layanan dan upload gambar (opsional)</div>
        </div>

        <button type="button" @click="addOpen=false"
                class="rounded-full border border-slate-200 px-4 py-2 hover:bg-slate-50">
          ✕
        </button>
      </div>

      <form class="mt-5 space-y-5"
            action="{{ route('admin.servis.store') }}"
            method="POST"
            enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          {{-- FORM --}}
          <div class="lg:col-span-2 space-y-4">
            <div>
              <label class="text-sm font-medium">Nama Layanan</label>
              <input name="nama_layanan"
                     class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                     required />
            </div>

            <div>
              <label class="text-sm font-medium">Kategori</label>
              <select name="id_kategori"
                      class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                      required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategori as $k)
                  <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="text-sm font-medium">Harga (Rp)</label>
              <input name="harga" type="number" min="0" step="1"
                     class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                     required />
              <div class="mt-1 text-xs text-slate-500">Masukkan angka saja (contoh: 75000)</div>
            </div>

            <div>
              <label class="text-sm font-medium">Deskripsi layanan</label>
              <textarea name="deskripsi" rows="5"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                        required></textarea>
            </div>
          </div>

          {{-- PANEL GAMBAR --}}
          <div class="lg:col-span-1">
            <div class="rounded-2xl border border-slate-200 p-4">
              <div class="text-sm font-semibold">Gambar</div>
              <div class="text-xs text-slate-500 mt-1">Opsional. JPG/PNG max 2MB.</div>

              <div class="mt-4">
                <div class="aspect-square w-full rounded-2xl border bg-slate-50 overflow-hidden flex items-center justify-center">
                  <template x-if="preview">
                    <img :src="preview" class="h-full w-full object-cover" alt="Preview gambar" />
                  </template>
                  <template x-if="!preview">
                    <div class="text-center">
                      <div class="text-sm text-slate-400">No Image</div>
                      <div class="text-xs text-slate-400 mt-1">Upload untuk menambahkan gambar</div>
                    </div>
                  </template>
                </div>

                <div class="mt-4 space-y-2">
                  <input id="addImageInput"
                         name="image"
                         type="file"
                         accept="image/*"
                         class="w-full rounded-xl border border-slate-200 px-4 py-3"
                         @change="setPreview($event)" />

                  <button type="button"
                          class="w-full rounded-xl border border-slate-200 px-4 py-2.5 hover:bg-slate-50 text-sm"
                          @click="resetPreview()">
                    Reset gambar
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-1">
          <button type="button" @click="addOpen=false"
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
