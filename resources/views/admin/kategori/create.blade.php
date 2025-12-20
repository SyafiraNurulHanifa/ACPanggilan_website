@extends('layouts.admin-cdn')
@section('title','Tambah Kategori')
@section('page_title','Kelola Kategori')

@section('content')
<div class="mb-6">
  <div class="text-2xl font-semibold">Kelola Kategori</div>
  <div class="text-sm text-slate-500">Tambah kategori layanan baru</div>
</div>

<div class="rounded-2xl border border-slate-200 bg-white p-6">
  <div class="flex items-start justify-between gap-4">
    <div>
      <div class="text-lg font-semibold">Tambah Kategori</div>
      <div class="text-sm text-slate-500">Isi nama kategori untuk menyimpan data</div>
    </div>

    <a href="{{ route('admin.kategori.index') }}"
       class="rounded-full border border-slate-200 px-5 py-2.5 hover:bg-slate-50">
      Kembali
    </a>
  </div>

  <form action="{{ route('admin.kategori.store') }}"
        method="POST"
        class="mt-6 space-y-4">
    @csrf

    <div>
      <label class="text-sm font-medium">Nama Kategori</label>
      <input type="text"
             name="nama_kategori"
             value="{{ old('nama_kategori') }}"
             class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-teal-200"
             placeholder="Contoh: Cuci AC"
             required>
      <div class="mt-1 text-xs text-slate-500">Maksimal 100 karakter.</div>
    </div>

    <div class="flex justify-end gap-3 pt-2">
      <a href="{{ route('admin.kategori.index') }}"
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
