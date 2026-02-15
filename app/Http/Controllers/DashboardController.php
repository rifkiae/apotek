<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\Supplier;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data dengan eager loading
        $penjualanTerbaru = Penjualan::with('pelanggan')->latest()->take(5)->get();
        $pembelianTerbaru = Pembelian::with('supplier')->latest()->take(5)->get();
        $obatStokRendah = Obat::where('stok', '<', 10)->get();

        // Hitung totals
        $totalObat = Obat::count();
        $totalSupplier = Supplier::count();
        $totalPelanggan = Pelanggan::count();
        $totalTransaksi = Penjualan::count() + Pembelian::count();

        return view('dashboard', compact(
            'penjualanTerbaru',
            'pembelianTerbaru',
            'obatStokRendah',
            'totalObat',
            'totalSupplier',
            'totalPelanggan',
            'totalTransaksi'
        ));
    }
}
