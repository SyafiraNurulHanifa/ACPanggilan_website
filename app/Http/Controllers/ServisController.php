<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use Illuminate\Http\Request;

class ServisController extends Controller
{
public function index(Request $request)
{
    $q = trim((string) $request->query('q', ''));
    $kategoriKey = (string) $request->query('kategori', 'semua'); // default: semua

    $kategoriMap = [
        'perawatan' => 'Perawatan',
        'perbaikan' => 'Perbaikan',
        'instalasi' => 'Instalasi',
    ];

    $query = Servis::with('kategori');

    // ✅ Filter kategori hanya jika bukan "semua"
    if ($kategoriKey !== 'semua') {
        $kategoriNama = $kategoriMap[$kategoriKey] ?? null;

        if ($kategoriNama) {
            $query->whereHas('kategori', function ($k) use ($kategoriNama) {
                $k->where('nama_kategori', $kategoriNama);
            });
        }
    }

    if ($q !== '') {
        $query->where('nama_layanan', 'like', "%{$q}%");
    }

    $services = $query
        ->orderBy('nama_layanan')
        ->paginate(9)
        ->withQueryString();

    return view('servis.index', [
        'services' => $services,
        'q' => $q,
        'kategori' => $kategoriKey,
        'kategoriNama' => $kategoriKey !== 'semua' ? ($kategoriMap[$kategoriKey] ?? null) : null,
    ]);
}

    // ✅ Konsisten dengan route: /layanan/{id_servis}
    public function show($id_servis)
    {
        $servis = Servis::with('kategori')->findOrFail($id_servis);

        return view('servis.show', compact('servis'));
    }
}
