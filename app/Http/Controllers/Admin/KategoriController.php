<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $kategori = Kategori::query()
            ->withCount('servis')
            ->when($q, fn($qq) => $qq->where('nama_kategori', 'like', "%{$q}%"))
            ->orderByDesc('id_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori', 'q'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        // rapihin input (hindari spasi doang)
        $nama = trim($validated['nama_kategori']);
        if ($nama === '') {
            return back()->with('error', 'Nama kategori tidak boleh kosong.')->withInput();
        }

        Kategori::create([
            'nama_kategori' => $nama,
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $nama = trim($validated['nama_kategori']);
        if ($nama === '') {
            return back()->with('error', 'Nama kategori tidak boleh kosong.')->withInput();
        }

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $nama,
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::withCount('servis')->findOrFail($id);

        // ✅ Cegah hapus kalau masih dipakai (lebih aman)
        if (($kategori->servis_count ?? 0) > 0) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki layanan.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
