<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\Rt;
use App\Models\Pengumuman;
use App\Models\PengajuanDokumen;
use App\Models\Users;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class LandingController extends Controller
{
    public function index()
{
    $penduduk = Penduduk::all();

    // ================== KATEGORI USIA ==================
    $usiaCounts = [
        'balita' => 0,
        'anak' => 0,
        'remaja' => 0,
        'dewasa' => 0,
        'lansia' => 0,
    ];

    foreach ($penduduk as $p) {
        $age = \Carbon\Carbon::parse($p->tanggal_lahir)->age;

        if ($age < 5) $usiaCounts['balita']++;
        elseif ($age <= 11) $usiaCounts['anak']++;
        elseif ($age <= 25) $usiaCounts['remaja']++;
        elseif ($age <= 59) $usiaCounts['dewasa']++;
        else $usiaCounts['lansia']++;
    }

    // ================== PENDIDIKAN ==================
    // hasil: ['Strata II' => 5, 'SLTA/Sederajat' => 7, ...]
    $pendidikanCounts = Penduduk::groupBy('pendidikan')
        ->selectRaw('pendidikan, COUNT(*) as total')
        ->pluck('total', 'pendidikan');

    // ================== PEKERJAAN ==================
    // hasil: ['Karyawan Swasta' => 10, 'Petani/Pekebun' => 4, ...]
    $pekerjaanCounts = Penduduk::groupBy('pekerjaan')
        ->selectRaw('pekerjaan, COUNT(*) as total')
        ->pluck('total', 'pekerjaan');
$pengumuman1 = Pengumuman::latest()->first();          // Pengumuman terbaru
$pengumuman2 = Pengumuman::latest()->skip(1)->first(); // Pengumuman kedua

return view('landing', [
    'data' => [
        'usia' => $usiaCounts,
        'pendidikan' => $pendidikanCounts,
        'pekerjaan' => $pekerjaanCounts,
    ],
    'pengumuman1' => $pengumuman1,
    'pengumuman2' => $pengumuman2,
]);

}

}
