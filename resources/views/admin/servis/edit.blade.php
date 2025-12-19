@extends('layouts.admin')
@section('title','Edit Servis')

@section('content')
<h3 class="mb-3">Edit Servis</h3>

<form action="{{ route('admin.servis.update', $servis->id_servis) }}" method="POST" enctype="multipart/form-data" class="card p-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_kategori" class="form-select" required>
            @foreach($kategori as $k)
                <option value="{{ $k->id_kategori }}" @selected($servis->id_kategori == $k->id_kategori)>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control"
               value="{{ old('nama_layanan', $servis->nama_layanan) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga', $servis->harga) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $servis->deskripsi) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Gambar</label>
        @if($servis->image_url)
            <div class="mb-2">
                <img src="{{ asset('storage/'.$servis->image_url) }}" style="height:120px;object-fit:cover;" class="rounded">
            </div>
        @endif
        <input type="file" name="image" class="form-control">
        <div class="text-muted small mt-1">Kosongkan jika tidak ingin mengubah gambar</div>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
