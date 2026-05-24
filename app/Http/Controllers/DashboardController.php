<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMotor    = Motor::count();
        $totalSeri     = Motor::distinct('seri')->count('seri');
        $hargaTertinggi = Motor::orderBy('harga', 'desc')->first();
        $hargaTerendah  = Motor::orderBy('harga', 'asc')->first();
        $avgHarga      = Motor::avg('harga');
        $avgCC         = Motor::avg('cc');

        $motorTerbaru  = Motor::orderBy('created_at', 'desc')->take(5)->get();

        $seriCount = Motor::selectRaw('seri, COUNT(*) as jumlah')
            ->groupBy('seri')
            ->orderBy('jumlah', 'desc')
            ->get();

        $tahunCount = Motor::selectRaw('tahun, COUNT(*) as jumlah')
            ->groupBy('tahun')
            ->orderBy('tahun', 'desc')
            ->get();

        $maxHP  = Motor::max('tenaga_hp');
        $minHP  = Motor::min('tenaga_hp');
        $maxCC  = Motor::max('cc');

        return view('dashboard', compact(
            'totalMotor', 'totalSeri', 'hargaTertinggi', 'hargaTerendah',
            'avgHarga', 'avgCC', 'motorTerbaru', 'seriCount', 'tahunCount',
            'maxHP', 'minHP', 'maxCC'
        ));
    }
}
