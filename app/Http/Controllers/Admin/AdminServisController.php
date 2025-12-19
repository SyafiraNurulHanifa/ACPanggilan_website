<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Servis;
use Illuminate\Http\Request;

class AdminServisController extends Controller
{
    public function index()
    {
        $servis = Servis::with('kategori')->orderByDesc('id_servis')->paginate(10);
        return view('admin.servis.index', compact('servis'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('admin.servis.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori'  => 'required|exists:kategori,id_kategori',
            'nama_layanan' => 'required|string|max:255',
            'harga'        => 'required|numeric',
            'deskripsi'    => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('id_kategori', 'nama_layanan', 'harga', 'deskripsi');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('servis', 'public');
            $data['image_url'] = $path;
        }

        Servis::create($data);

        return redirect()->route('admin.servis.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $servis = Servis::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori')->get();
        return view('admin.servis.edit', compact('servis', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kategori'  => 'required|exists:kategori,id_kategori',
            'nama_layanan' => 'required|string|max:255',
            'harga'        => 'required|numeric',
            'deskripsi'    => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $servis = Servis::findOrFail($id);
        $data = $request->only('id_kategori', 'nama_layanan', 'harga', 'deskripsi');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('servis', 'public');
            $data['image_url'] = $path;
        }

        $servis->update($data);

        return redirect()->route('admin.servis.index')->with('success', 'Layanan berhasil diupdate.');
    }

    public function destroy($id)
    {
        $servis = Servis::findOrFail($id);
        $servis->delete();

        return redirect()->route('admin.servis.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
