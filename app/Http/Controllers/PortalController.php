<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function home()
    {
        $jadwalUnggulan = Training::query()
            ->latest()
            ->take(3)
            ->get();

        return view('home', [
            'jadwalUnggulan' => $jadwalUnggulan,
        ]);
    }

    public function pelatihan(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $status = $request->query('status', 'Semua');

        $allowedKategori = ['Semua', 'Pelatihan', 'Sertifikasi'];
        $allowedStatus = ['Semua', 'Buka', 'Tutup'];

        if (! in_array($kategori, $allowedKategori, true)) {
            $kategori = 'Semua';
        }
        if (! in_array($status, $allowedStatus, true)) {
            $status = 'Semua';
        }

        $query = Training::query()->latest();

        if ($kategori !== 'Semua') {
            $query->where('category', $kategori);
        }

        if ($status !== 'Semua') {
            $query->where('status', $status);
        }

        return view('pelatihan.index', [
            'jadwal' => $query->get(),
            'kategoriAktif' => $kategori,
            'statusAktif' => $status,
        ]);
    }

    public function show(Training $training)
    {
        return view('pelatihan.show', [
            'training' => $training,
        ]);
    }
}