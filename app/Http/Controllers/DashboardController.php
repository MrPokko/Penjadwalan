<?php

namespace App\Http\Controllers;

use App\Models\JadwalDokter;
use App\Models\JanjiTemu;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
            'verified',
            new Middleware(PermissionMiddleware::using('dashboard'), only: ['index']),
        ];
    }


    public function index(Request $request)
    {
        $totalPasien = User::role('pasien')->count();
        $totalDokter = User::role('dokter')->count();
        $totalJanjiTemu = JanjiTemu::count();
        $totalJadwalDokter = JadwalDokter::count();

        // Jika Dokter
        if (Auth::user()->hasRole('dokter')) {
            $totalJanjiTemu = JanjiTemu::select(
                'janji_temu.id',
                'janji_temu.id_jadwal_dokter',
                'jadwal_dokter.id_ruangan',
                'ruangan.id_dokter',
                'dokter.id_user'
            )
                ->leftJoin('jadwal_dokter', 'janji_temu.id_jadwal_dokter', '=', 'jadwal_dokter.id')
                ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
                ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id')
                ->where('dokter.id_user', Auth::user()->id)
                ->count();

            $totalJadwalDokter = JadwalDokter::select(
                'jadwal_dokter.id',
                'jadwal_dokter.id_ruangan',
                'ruangan.id_dokter',
                'dokter.id_user'
            )
                ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
                ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id')
                ->where('dokter.id_user', Auth::user()->id)
                ->count();
        }
        return view('backend.dashboard.index', compact('totalPasien', 'totalDokter', 'totalJanjiTemu', 'totalJadwalDokter'));
    }
}
