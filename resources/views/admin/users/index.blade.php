@extends('layouts.admin-cdn')
@section('title','Manajemen Pengguna')
@section('page_title','Manajemen Pengguna')

@section('content')
<div class="mb-6">
  <div class="text-2xl font-semibold">Manajemen Pengguna</div>
  <div class="text-sm text-slate-500">Kelola akun admin dan customer</div>
</div>

{{-- SEARCH --}}
<form method="GET" class="mb-4">
  <div class="relative">
    <input name="keyword"
           value="{{ $request->keyword }}"
           placeholder="Cari nama, email, atau nomor HP..."
           class="w-full rounded-full border border-slate-200 bg-white px-5 py-3 pr-12 outline-none focus:ring-2 focus:ring-teal-200">
    @if($request->role)
      <input type="hidden" name="role" value="{{ $request->role }}">
    @endif
    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">🔍</button>
  </div>
</form>

{{-- FILTER ROLE --}}
@php
  $tab = "rounded-full border px-4 py-2 text-sm";
  $active = "border-brand bg-teal-50 text-brand";
  $inactive = "border-slate-200 hover:bg-slate-50";
@endphp

<div class="flex items-center gap-2 mb-4">
  <a href="{{ route('admin.users.index', ['keyword'=>$request->keyword]) }}"
     class="{{ $tab }} {{ !$request->role ? $active : $inactive }}">
    Semua
  </a>

  <a href="{{ route('admin.users.index', ['keyword'=>$request->keyword,'role'=>'admin']) }}"
     class="{{ $tab }} {{ $request->role==='admin' ? $active : $inactive }}">
    Admin
  </a>

  <a href="{{ route('admin.users.index', ['keyword'=>$request->keyword,'role'=>'customer']) }}"
     class="{{ $tab }} {{ $request->role==='customer' ? $active : $inactive }}">
    Customer
  </a>
</div>

{{-- TABLE --}}
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
  <table class="w-full text-sm">
    <thead class="bg-brand text-white">
      <tr>
        <th class="px-4 py-3 text-left">Nama</th>
        <th class="px-4 py-3 text-left">Email</th>
        <th class="px-4 py-3 text-left">Nomor Telepon</th>
        <th class="px-4 py-3 text-left">Role</th>
        <th class="px-4 py-3 text-left">Password</th>
        <th class="px-4 py-3 text-left">Created At</th>
        <th class="px-4 py-3 text-left w-32">Aksi</th>
      </tr>
    </thead>

    <tbody class="divide-y divide-slate-100">
      @forelse($users as $u)
        <tr class="hover:bg-slate-50">
          <td class="px-4 py-3 font-medium">{{ $u->nama }}</td>
          <td class="px-4 py-3">{{ $u->email }}</td>
          <td class="px-4 py-3">{{ $u->no_hp ?? '-' }}</td>

          {{-- ROLE BADGE --}}
          <td class="px-4 py-3">
            @php
              $roleColor = match($u->role) {
                'super_admin' => 'bg-purple-100 text-purple-700',
                'admin' => 'bg-blue-100 text-blue-700',
                default => 'bg-emerald-100 text-emerald-700',
              };
            @endphp

            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $roleColor }}">
              {{ str_replace('_',' ', ucfirst($u->role)) }}
            </span>
          </td>

          <td class="px-4 py-3 text-slate-400">(Hashed password)</td>
          <td class="px-4 py-3">{{ optional($u->created_at)->format('d/m/Y') }}</td>

          <td class="px-4 py-3">
            <a href="{{ route('admin.users.show', $u->id_users) }}"
               class="text-brand hover:underline">
              Lihat Detail
            </a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="px-4 py-10 text-center text-slate-500">
            Tidak ada data pengguna
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $users->links() }}
</div>
@endsection
