@extends('layouts.admin')
@section('title','Tambah Kategori')

@section('content')
<h3 class="mb-3">Tambah Kategori</h3>

<form action="{{ route('admin.kategori.store') }}" method="POST" class="card p-3">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori') }}" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
