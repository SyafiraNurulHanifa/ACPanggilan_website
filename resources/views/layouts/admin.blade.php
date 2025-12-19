<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin ACPanggilan</a>

        <div class="d-flex align-items-center gap-3">
            <span class="text-white">
                {{ auth()->user()->nama }}
                @if(auth()->user()->isSuperAdmin())
                    <span class="badge bg-warning text-dark ms-1">Super Admin</span>
                @else
                    <span class="badge bg-secondary ms-1">Admin</span>
                @endif
            </span>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="list-group">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">
                    Dashboard
                </a>

                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.users.index') }}" class="list-group-item list-group-item-action">
                        Kelola User
                    </a>
                @endif

                <a href="{{ route('admin.kategori.index') }}" class="list-group-item list-group-item-action">
                    Kategori
                </a>

                <a href="{{ route('admin.servis.index') }}" class="list-group-item list-group-item-action">
                    Servis
                </a>

                <a href="{{ route('admin.transaksi.index') }}" class="list-group-item list-group-item-action">
                    Transaksi
                </a>

                <a href="{{ route('home') }}" class="list-group-item list-group-item-action">
                    Kembali ke Website
                </a>
            </div>
        </div>

        <div class="col-md-9">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
@if(session('login_ok'))
    <div class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/40 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl border border-slate-200 relative">
            <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-xl bg-emerald-100">
                <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h3 class="text-center text-lg font-extrabold tracking-wide text-slate-900">
                LOGIN BERHASIL
            </h3>

            <div class="mt-6 flex justify-center">
                <a href="{{ session('login_ok_redirect', route('home')) }}"
                   class="inline-flex items-center justify-center rounded-xl bg-[#0E6B74] px-6 py-3 text-sm font-bold text-white hover:bg-[#0B5F67]">
                    Lanjut
                </a>
            </div>
        </div>
    </div>
@endif

</body>
</html>
