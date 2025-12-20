<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminServisController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $kat = $request->query('kat'); // id_kategori

        $kategori = Kategori::orderBy('nama_kategori')->get();

        $servis = Servis::query()
            ->with('kategori')
            ->when($q, fn($qq) => $qq->where('nama_layanan', 'like', "%{$q}%"))
            ->when($kat, fn($qq) => $qq->where('id_kategori', $kat))
            ->orderByDesc('id_servis')
            ->paginate(10)
            ->withQueryString();

        return view('admin.servis.index', compact('servis', 'kategori', 'q', 'kat'));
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
            'harga'        => 'required|numeric|min:0',
            'deskripsi'    => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('id_kategori', 'nama_layanan', 'harga', 'deskripsi');

        // ✅ Upload langsung ke public/storage/servis (tanpa symlink)
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // pastikan folder tujuan ada
            $dest = public_path('storage/servis');
            if (!is_dir($dest)) {
                @mkdir($dest, 0775, true);
            }

            // nama file aman & unik
            $ext = $file->getClientOriginalExtension();
            $filename = Str::uuid()->toString() . '.' . $ext;

            $file->move($dest, $filename);

            // disimpan ke DB: "servis/namafile.jpg"
            $data['image_url'] = 'servis/' . $filename;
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
            'harga'        => 'required|numeric|min:0',
            'deskripsi'    => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $servis = Servis::findOrFail($id);
        $data = $request->only('id_kategori', 'nama_layanan', 'harga', 'deskripsi');

        // ✅ Kalau upload gambar baru: hapus gambar lama (opsional tapi rapi)
        if ($request->hasFile('image')) {
            // hapus file lama jika ada
            if (!empty($servis->image_url)) {
                $oldPath = public_path('storage/' . $servis->image_url);
                if (file_exists($oldPath) && is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('image');

            $dest = public_path('storage/servis');
            if (!is_dir($dest)) {
                @mkdir($dest, 0775, true);
            }

            $ext = $file->getClientOriginalExtension();
            $filename = Str::uuid()->toString() . '.' . $ext;

            $file->move($dest, $filename);

            $data['image_url'] = 'servis/' . $filename;
        }

        $servis->update($data);

        return redirect()->route('admin.servis.index')->with('success', 'Layanan berhasil diupdate.');
    }

    public function destroy($id)
    {
        $servis = Servis::findOrFail($id);

        // ✅ hapus file gambar juga biar tidak numpuk
        if (!empty($servis->image_url)) {
            $path = public_path('storage/' . $servis->image_url);
            if (file_exists($path) && is_file($path)) {
                @unlink($path);
            }
        }

        $servis->delete();

        return redirect()->route('admin.servis.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
