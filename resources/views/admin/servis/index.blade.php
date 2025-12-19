@extends('layouts.admin')
@section('title','Servis')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="m-0">Servis</h3>
    <a href="{{ route('admin.servis.create') }}" class="btn btn-primary">Tambah</a>
</div>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th width="70">ID</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th width="120">Gambar</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($servis as $s)
        <tr>
            <td>{{ $s->id_servis }}</td>
            <td>{{ $s->nama_layanan }}</td>
            <td>{{ $s->kategori->nama_kategori ?? '-' }}</td>
            <td>Rp {{ number_format($s->harga,0,',','.') }}</td>
            <td>
                @if($s->image_url)
                    <img src="{{ asset('storage/'.$s->image_url) }}" style="height:60px;object-fit:cover;" class="rounded">
                @else
                    <span class="text-muted small">-</span>
                @endif
            </td>
            <td>
                <a class="btn btn-warning btn-sm" href="{{ route('admin.servis.edit', $s->id_servis) }}">Edit</a>
                <form action="{{ route('admin.servis.destroy', $s->id_servis) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada servis.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $servis->links() }}
@endsection
