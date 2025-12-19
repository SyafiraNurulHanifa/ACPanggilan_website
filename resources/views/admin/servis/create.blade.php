@extends('layouts.admin')
@section('title','Tambah Servis')

@section('content')
<h3 class="mb-3">Tambah Servis</h3>

<form action="{{ route('admin.servis.store') }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_kategori" class="form-select" required>
            <option value="">-- pilih --</option>
            @foreach($kategori as $k)
                <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control" value="{{ old('nama_layanan') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Gambar (opsional)</label>
        <input type="file" name="image" class="form-control">
        <div class="text-muted small mt-1">jpg/png max 2MB</div>
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
