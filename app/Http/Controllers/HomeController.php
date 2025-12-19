<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Servis;

class HomeController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        $servis = Servis::with('kategori')->latest()->take(6)->get();

        return view('home');
    }
}
