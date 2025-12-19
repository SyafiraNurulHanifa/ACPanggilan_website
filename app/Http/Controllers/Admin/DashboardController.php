<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Models\Transaksi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTransaksi = Transaksi::count();
        $totalServis = Servis::count();
        $totalCustomer = User::where('role', 'customer')->count();

        $transaksiBaru = Transaksi::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalTransaksi',
            'totalServis',
            'totalCustomer',
            'transaksiBaru'
        ));
    }
}
