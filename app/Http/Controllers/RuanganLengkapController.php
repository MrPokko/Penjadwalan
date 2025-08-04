<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RuanganLengkapController extends Controller
{
    //make function data
    public function data()
    {
        $ruanganLengkap = DB::table('ruangan')
            ->select(
                'ruangan.id',
                'ruangan.nama_ruangan',
                'ruangan.id_dokter',
                'dokter.nama_dokter',
                'dokter.id as id_dokter',
                'dokter.id_kategori_dokter',
                'kategori_dokter.kategori_dokter',
            )
            ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id')
            ->leftJoin('kategori_dokter', 'dokter.id_kategori_dokter', '=', 'kategori_dokter.id')
            ->get();
        return response()->json($ruanganLengkap);
    }
}
