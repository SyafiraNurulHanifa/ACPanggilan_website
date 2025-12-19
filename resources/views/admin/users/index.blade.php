@extends('layouts.admin')
@section('title','Kelola User')

@section('content')
<h3 class="mb-3">Kelola User</h3>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Cari nama/email/no hp...">
    </div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">Semua Role</option>
            <option value="customer" @selected(request('role')=='customer')>Customer</option>
            <option value="admin" @selected(request('role')=='admin')>Admin</option>
            <option value="super_admin" @selected(request('role')=='super_admin')>Super Admin</option>
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<table class="table table-bordered align-middle">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Role</th>
            <th width="260">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse($users as $u)
        <tr>
            <td>{{ $u->id_users }}</td>
            <td>{{ $u->nama }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->no_hp }}</td>
            <td>
                <span class="badge bg-secondary">{{ $u->role }}</span>
            </td>
            <td class="d-flex gap-2">
                <a class="btn btn-primary btn-sm" href="{{ route('admin.users.show', $u->id_users) }}">Detail</a>

                <form action="{{ route('admin.users.updateRole', $u->id_users) }}" method="POST">
                    @csrf @method('PUT')
                    <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="customer" @selected($u->role=='customer')>customer</option>
                        <option value="admin" @selected($u->role=='admin')>admin</option>
                        <option value="super_admin" @selected($u->role=='super_admin')>super_admin</option>
                    </select>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Tidak ada user.</td></tr>
    @endforelse
    </tbody>
</table>

{{ $users->links() }}
@endsection
