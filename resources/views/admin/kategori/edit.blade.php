@extends('layouts.admin')
@section('title','Edit Kategori')

@section('content')
<h3 class="mb-3">Edit Kategori</h3>

<form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}" method="POST" class="card p-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control"
               value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required>
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
