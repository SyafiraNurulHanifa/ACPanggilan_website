@extends('layouts.admin')
@section('title','Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0">Kategori</h3>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">Tambah</a>
</div>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th width="80">ID</th>
            <th>Nama Kategori</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($kategori as $k)
        <tr>
            <td>{{ $k->id_kategori }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>
                <a class="btn btn-warning btn-sm" href="{{ route('admin.kategori.edit', $k->id_kategori) }}">Edit</a>
                <form action="{{ route('admin.kategori.destroy', $k->id_kategori) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted">Belum ada kategori.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $kategori->links() }}
@endsection
