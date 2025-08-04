<?php

namespace App\Services;

use App\Models\JanjiTemu;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;
use Carbon\Carbon;

class JanjiTemuService
{
  public function showJanjiTemu($id)
  {
    try {
      $janjiTemu = JanjiTemu::select(
        'janji_temu.id',
        'janji_temu.id_pasien',
        'janji_temu.id_jadwal_dokter',
        'janji_temu.status_verif',
        'janji_temu.keterangan',
        'janji_temu.tanggal',
        'pasien.nama_pasien',
        'jadwal_dokter.jam_awal',
        'jadwal_dokter.jam_akhir',
        'jadwal_dokter.id_ruangan',
        'ruangan.nama_ruangan',
        'ruangan.id_dokter',
        'dokter.nama_dokter',
      )
        ->leftJoin('pasien', 'janji_temu.id_pasien', '=', 'pasien.id')
        ->leftJoin('jadwal_dokter', 'janji_temu.id_jadwal_dokter', '=', 'jadwal_dokter.id')
        ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
        ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id')
        ->where('janji_temu.id', '=', $id)->first();

        //formated tanggal with indonesia carbon
        Carbon::setLocale('id');
        $janjiTemu->tanggal = Carbon::parse($janjiTemu->tanggal)->translatedFormat('d F Y');
        $janjiTemu->jam_awal = Carbon::parse($janjiTemu->jam_awal)->format('H:i');
        $janjiTemu->jam_akhir = Carbon::parse($janjiTemu->jam_akhir)->format('H:i');

      return ['status' => true, 'janji_temu' => $janjiTemu];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal menampilkan data janji temu : ' . $e->getMessage()];
    }
  }

  public function verifJanjiTemu(JanjiTemu $janjiTemu, $statusVerif)
  {
      // Validasi status yang diterima
      $validStatuses = ['Belum Verifikasi', 'Sudah Verifikasi', 'Ditolak'];

      if (!in_array($statusVerif, $validStatuses)) {
          return ['status' => false, 'message' => 'Status verifikasi tidak valid'];
      }

      DB::beginTransaction();
      try {
          // Update status verifikasi janji temu
          $janjiTemu->update(['status_verif' => $statusVerif]);

          DB::commit();
          return ['status' => true, 'janji_temu' => $janjiTemu];
      } catch (Exception $e) {
          DB::rollback();
          return ['status' => false, 'message' => 'Gagal mengubah status verifikasi janji temu: ' . $e->getMessage()];
      }
  }


  public function getJanjiTemuQuery()
  {
    try {
      return DB::table('janji_temu')
        ->select(
          'janji_temu.id',
          'janji_temu.tanggal',
          'janji_temu.keterangan',
          'janji_temu.status_verif',
          'janji_temu.id_pasien',
          'pasien.nama_pasien',
          'janji_temu.id_jadwal_dokter',
          'jadwal_dokter.jam_awal',
          'jadwal_dokter.jam_akhir',
          'jadwal_dokter.id_ruangan',
          'ruangan.nama_ruangan',
          'ruangan.id_dokter',
          'dokter.nama_dokter',
        )
        ->leftJoin('pasien', 'janji_temu.id_pasien', '=', 'pasien.id')
        ->leftJoin('jadwal_dokter', 'janji_temu.id_jadwal_dokter', '=', 'jadwal_dokter.id')
        ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
        ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id');
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data janji temu : ' . $e->getMessage()];
    }
  }

  public function searchJanjiTemus($query, $search)
  {
    try {
      return $query->where(function ($q) use ($search) {
        $q->where('pasien.nama_pasien', 'like', "%{$search}%")
          ->orWhere('janji_temu.tanggal', 'like', "%{$search}%")
          ->orWhere('jadwal_dokter.jam_awal', 'like', "%{$search}%")
          ->orWhere('jadwal_dokter.jam_akhir', 'like', "%{$search}%")
          ->orWhere('dokter.nama_dokter', 'like', "%{$search}%")
          ->orWhere('ruangan.nama_ruangan', 'like', "%{$search}%")
          ->orWhere('janji_temu.keterangan', 'like', "%{$search}%")
          ->orWhere('janji_temu.status_verif', 'like', "%{$search}%");
      });
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mencari data janji temu : ' . $e->getMessage()];
    }
  }
}
