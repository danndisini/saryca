<?php

namespace App\Http\Controllers;

use App\Charts\DataPendudukChart;
use App\Charts\DataPendudukRTChart;
use App\Charts\KasRWChart;
use App\Models\Dokumen;
use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Models\PengajuanDokumen;
use App\Models\Pengumuman;
use App\Models\Rt;
use App\Models\Rw;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(DataPendudukChart $dataPendudukChart, DataPendudukRTChart $dataPendudukRTChart)
    {
        if (auth()->user()->role == 'RW') {
            if (!Rw::where('nik_rw', auth()->user()->nik)->first()) {
                auth()->logout();
                return redirect(route('landing'))->with('info', 'Anda harus terdaftar sebagai Ketua RT atau Ketua RW terlebih dahulu untuk bisa masuk.');
            }

            $jumlahRt = Cache::remember('jumlahRt', 100, function () {
                return Rt::count();
            });

            $jumlahKeluarga = Keluarga::count();
            // });

            $jumlahPenduduk = Penduduk::count();
            // });

            $jumlahAnakAnak = Cache::remember('jumlahAnakAnak', 100, function () {
                $date = \Carbon\Carbon::now()->subYears(15)->format('Y-m-d');
                $penduduk = Penduduk::where('tanggal_lahir', '>', $date)->select(['nik', 'nama', 'tempat_lahir', 'tanggal_lahir']);
                return $penduduk->count();
            });

            $jumlahUsiaProduktif = Cache::remember('jumlahUsiaProduktif', 100, function () {
                $dateMin = \Carbon\Carbon::now()->subYears(65)->format('Y-m-d');
                $dateMax = \Carbon\Carbon::now()->subYears(15)->format('Y-m-d');
                $penduduk = Penduduk::whereBetween('tanggal_lahir', [$dateMin, $dateMax]);
                return $penduduk->count();
            });

            $jumlahLansia = Cache::remember('jumlahLansia', 100, function () {
                $date = \Carbon\Carbon::now()->subYears(66)->format('Y-m-d');
                $penduduk = Penduduk::where('tanggal_lahir', '<=', $date)->select(['nik', 'nama', 'tempat_lahir', 'tanggal_lahir']);
                return $penduduk->count();
            });

            $jumlahPengumuman = Cache::remember('jumlahPengumuman', 100, function () {
                return Pengumuman::count();
            });

            $jumlahDokumen = Cache::remember('jumlahDokumen', 100, function () {
                return Dokumen::count();
            });

            $jumlahPengajuanDokumenNew = Cache::remember('jumlahPengajuanDokumenNew', 100, function () {
                return PengajuanDokumen::where('status_pengajuan', 'Baru')->count();
            });

            $jumlahPengajuanDokumenAcc = Cache::remember('jumlahPengajuanDokumenAcc', 100, function () {
                return PengajuanDokumen::where('status_pengajuan', 'Disetujui')->count();
            });

            $jumlahPengajuanDokumenDec = Cache::remember('jumlahPengajuanDokumenDec', 100, function () {
                return PengajuanDokumen::where('status_pengajuan', 'Ditolak')->count();
            });

            $jumlahPengajuanDokumen = Cache::remember('jumlahPengajuanDokumen', 100, function () {
                return PengajuanDokumen::count();
            });

            $data['dataPendudukChart'] = $dataPendudukChart->build();
        } else if (auth()->user()->role == 'RT') {
            if (!Rt::where('nik_rt', auth()->user()->nik)->first()) {
                auth()->logout();
                return redirect(route('landing'))->with('info', 'Anda harus terdaftar sebagai Ketua RT atau Ketua RW terlebih dahulu untuk bisa masuk.');
            }
            $rt = Rt::where('nik_rt', auth()->user()->nik)->first()->toArray();
            $noRt = $rt['no_rt']; // Simpan nomor RT di variabel

            $jumlahKeluarga = Cache::remember('jumlahKeluarga', 100, function () use ($noRt) {
                return Keluarga::where('no_rt', $noRt)->count();
            });

            $jumlahPenduduk = Cache::remember('jumlahPenduduk', 100, function () use ($noRt) {
                return Penduduk::where('no_rt', $noRt)->count();
            });

            $jumlahAnakAnak = Cache::remember('jumlahAnakAnak', 100, function () use ($noRt) {
                $date = \Carbon\Carbon::now()->subYears(15)->format('Y-m-d');
                $penduduk = Penduduk::where('no_rt', $noRt)->where('tanggal_lahir', '>', $date)->paginate(25);
                return $penduduk->total();
            });

            $jumlahUsiaProduktif = Cache::remember('jumlahUsiaProduktif', 100, function () use ($noRt) {
                $dateMin = \Carbon\Carbon::now()->subYears(65)->format('Y-m-d');
                $dateMax = \Carbon\Carbon::now()->subYears(15)->format('Y-m-d');
                $penduduk = Penduduk::where('no_rt', $noRt)->whereBetween('tanggal_lahir', [$dateMin, $dateMax])->paginate(25);
                return $penduduk->total();
            });

            $jumlahLansia = Cache::remember('jumlahLansia', 100, function () use ($noRt) {
                $date = \Carbon\Carbon::now()->subYears(66)->format('Y-m-d');
                $penduduk = Penduduk::where('no_rt', $noRt)->where('tanggal_lahir', '<=', $date)->paginate(25);
                return $penduduk->total();
            });

            $jumlahPengajuanDokumenNew = Cache::remember('jumlahPengajuanDokumenNew', 100, function () use ($noRt) {
                return PengajuanDokumen::whereHas('penduduk', function ($query) use ($noRt) {
                    $query->where('no_rt', $noRt);
                })->where('status_pengajuan', 'Baru')->count();
            });

            $jumlahPengajuanDokumenAcc = Cache::remember('jumlahPengajuanDokumenAcc', 100, function () use ($noRt) {
                return PengajuanDokumen::whereHas('penduduk', function ($query) use ($noRt) {
                    $query->where('no_rt', $noRt);
                })->where('status_pengajuan', 'Disetujui')->count();
            });

            $jumlahPengajuanDokumenDec = Cache::remember('jumlahPengajuanDokumenDec', 100, function () use ($noRt) {
                return PengajuanDokumen::whereHas('penduduk', function ($query) use ($noRt) {
                    $query->where('no_rt', $noRt);
                })->where('status_pengajuan', 'Ditolak')->count();
            });

            $jumlahPengajuanDokumen = Cache::remember('jumlahPengajuanDokumen', 100, function () use ($noRt) {
                return PengajuanDokumen::whereHas('penduduk', function ($query) use ($noRt) {
                    $query->where('no_rt', $noRt);
                })->count();
            });

$penduduk = Penduduk::all();

$jumlahBalita = 0;   // 0–4 tahun
$jumlahAnak = 0;     // 5–11 tahun
$jumlahRemaja = 0;   // 12–25 tahun
$jumlahDewasa = 0;   // 26–59 tahun
$jumlahLansia = 0;   // 60+ tahun

foreach ($penduduk as $p) {
    $age = \Carbon\Carbon::parse($p->tanggal_lahir)->age;

    if ($age < 5) {
        $jumlahBalita++;
    } elseif ($age <= 11) {
        $jumlahAnak++;
    } elseif ($age <= 25) {
        $jumlahRemaja++;
    } elseif ($age <= 59) {
        $jumlahDewasa++;
    } else {
        $jumlahLansia++;
    }
}


            $dataPendRt['dataPendudukRTChart'] = $dataPendudukRTChart->build();
            return view('auth.dashboard', compact(
                'jumlahKeluarga',
                'jumlahPenduduk',
                'jumlahAnakAnak',
                'jumlahUsiaProduktif',
                'jumlahLansia',
                'jumlahPengajuanDokumenNew',
                'jumlahPengajuanDokumenAcc',
                'jumlahPengajuanDokumenDec',
                'jumlahPengajuanDokumen',
                'dataPendRt',
                'jumlahBalita',
                'jumlahAnak',
                'jumlahRemaja',
                'jumlahDewasa',
                'jumlahLansia'
            ));
        }

        return view('auth.dashboard');
    }
}
