@extends('layouts.admin-cdn')
@section('title','Edit Layanan')
@section('page_title','Kelola Layanan & Jasa')

@section('content')
<div class="mb-6">
  <div class="text-2xl font-semibold">Kelola Layanan & Jasa</div>
  <div class="text-sm text-slate-500">Manajemen layanan dan jasa AC</div>
</div>

@php
  // Dengan revisi controller: image_url disimpan "servis/xxx.jpg"
  // Maka URL publiknya: /storage/servis/xxx.jpg
  $currentImage = (!empty($servis->image_url))
      ? asset('storage/'.$servis->image_url)
      : '';
@endphp

<div
  class="rounded-2xl border border-slate-200 bg-white p-6"
  x-data="{
    preview: @js($currentImage),
    objectUrl: null,
    setPreview(e) {
      const file = e.target.files?.[0];
      if (!file) return;

      if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
      this.objectUrl = URL.createObjectURL(file);
      this.preview = this.objectUrl;
    },
    clearPreview() {
      if (this.objectUrl) URL.revokeObjectURL(this.objectUrl);
      this.objectUrl = null;
      this.preview = @js($currentImage);
      // reset input file dilakukan lewat DOM (lihat tombol 'Reset')
    }
  }"
>
  <div class="flex items-start justify-between gap-4">
    <div>
      <div class="text-lg font-semibold">Edit Layanan</div>
      <div class="text-sm text-slate-500">Perbarui data layanan</div>
    </div>

    <a href="{{ route('admin.servis.index') }}"
       class="rounded-full border border-slate-200 px-5 py-2.5 hover:bg-slate-50">
      Kembali
    </a>
  </div>

  <form class="mt-6 space-y-5"
        action="{{ route('admin.servis.update', $servis->id_servis) }}"
        method="POST"
        enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Grid: form utama + panel gambar (lebih mirip admin figma) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      {{-- FORM UTAMA --}}
      <div class="lg:col-span-2 space-y-4">
        <div>
          <label class="text-sm font-medium">Nama Layanan</label>
          <input name="nama_layanan"
                 value="{{ old('nama_layanan', $servis->nama_layanan) }}"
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
              <option value="{{ $k->id_kategori }}"
                @selected(old('id_kategori', $servis->id_kategori) == $k->id_kategori)>
                {{ $k->nama_kategori }}
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="text-sm font-medium">Harga (Rp)</label>
          <input name="harga" type="number" min="0" step="1"
                 value="{{ old('harga', (int)$servis->harga) }}"
                 class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                 required />
          <div class="mt-1 text-xs text-slate-500">Masukkan angka saja (contoh: 75000)</div>
        </div>

        <div>
          <label class="text-sm font-medium">Deskripsi layanan</label>
          <textarea name="deskripsi" rows="5"
                    class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
                    required>{{ old('deskripsi', $servis->deskripsi) }}</textarea>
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
                <img :src="preview" class="h-full w-full object-cover" alt="Preview gambar layanan" />
              </template>
              <template x-if="!preview">
                <div class="text-center">
                  <div class="text-sm text-slate-400">No Image</div>
                  <div class="text-xs text-slate-400 mt-1">Upload untuk menambahkan gambar</div>
                </div>
              </template>
            </div>

            <div class="mt-4 space-y-2">
              <input id="imageInput"
                     name="image"
                     type="file"
                     accept="image/*"
                     class="w-full rounded-xl border border-slate-200 px-4 py-3"
                     @change="setPreview($event)" />

              <div class="flex items-center gap-2">
                <button type="button"
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-2.5 hover:bg-slate-50 text-sm"
                        @click="
                          clearPreview();
                          const el = document.getElementById('imageInput');
                          if (el) el.value = '';
                        ">
                  Reset
                </button>

                <a class="flex-1 text-center rounded-xl bg-brand px-4 py-2.5 text-white hover:opacity-90 text-sm"
                   href="{{ route('admin.servis.index') }}">
                  List
                </a>
              </div>

              <div class="text-xs text-slate-500">
                Kalau tidak upload, gambar lama tetap dipakai.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- ACTIONS --}}
    <div class="flex justify-end gap-3 pt-1">
      <a href="{{ route('admin.servis.index') }}"
         class="rounded-full border border-slate-200 px-6 py-2.5 hover:bg-slate-50">
        Batal
      </a>

      <button class="rounded-full bg-brand px-6 py-2.5 text-white hover:opacity-90">
        Simpan
      </button>
    </div>
  </form>
</div>
@endsection
