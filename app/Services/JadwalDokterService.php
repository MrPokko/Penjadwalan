<?php

namespace App\Services;

use App\Models\JadwalDokter;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class JadwalDokterService
{
  public function createJadwalDokter($data)
  {
    DB::beginTransaction();
    try {
      $data['id'] = Str::uuid();
      $jadwalDokter = JadwalDokter::create($data);

      DB::commit();
      return ['status' => true, 'jadwal_dokter' => $jadwalDokter];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menambah jadwal dokter : ' . $e->getMessage()];
    }
  }

  public function updateJadwalDokter(JadwalDokter $jadwalDokter, $data)
  {
    DB::beginTransaction();
    try {
      $jadwalDokter->update($data);

      DB::commit();
      return ['status' => true, 'jadwal_dokter' => $jadwalDokter];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal mengubah jadwal dokter : ' . $e->getMessage()];
    }
  }

  public function deleteJadwalDokter(JadwalDokter $jadwalDokter)
  {
    DB::beginTransaction();
    try {
      $jadwalDokter->delete();
      DB::commit();
      return ['status' => true];
    } catch (QueryException $e) {
      DB::rollback();
      if ($e->getCode() === '23000') {
        return ['status' => false, 'message' => 'Gagal menghapus jadwal dokter: Jadwal Dokter ini masih memiliki data terkait.'];
      }
      return ['status' => false, 'message' => 'Gagal menghapus jadwal dokter : ' . $e->getMessage()];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menghapus jadwal dokter : ' . $e->getMessage()];
    }
  }

  public function editJadwalDokter(JadwalDokter $jadwalDokter)
  {
    try {
      return ['status' => true, 'jadwal_dokter' => $jadwalDokter];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data jadwal dokter ' . $e->getMessage()];
    }
  }

  public function getJadwalDokterQuery()
  {
    try {
      return JadwalDokter::select(
        'jadwal_dokter.id',
        'jadwal_dokter.jam_awal',
        'jadwal_dokter.jam_akhir',
        'jadwal_dokter.maksimal_pasien',
        'jadwal_dokter.status',
        'jadwal_dokter.id_ruangan',
        'ruangan.nama_ruangan',
        'ruangan.id_dokter',
        'dokter.nama_dokter',
      )
        ->leftJoin('ruangan', 'jadwal_dokter.id_ruangan', '=', 'ruangan.id')
        ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id');

    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data jadwal dokter : ' . $e->getMessage()];
    }
  }

  public function searchJadwalDokters($query, $search)
  {
    try {
      return $query->where(function ($q) use ($search) {
        $q->where('dokter.nama_dokter', 'like', "%{$search}%")
          ->orWhere('jadwal_dokter.jam_awal', 'like', "%{$search}%")
          ->orWhere('jadwal_dokter.jam_akhir', 'like', "%{$search}%")
          ->orWhere('ruangan.nama_ruangan', 'like', "%{$search}%")
          ->orWhere('jadwal_dokter.maksimal_pasien', 'like', "%{$search}%")
          ->orWhere('jadwal_dokter.status', 'like', "%{$search}%");
      });
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mencari data jadwal dokter : ' . $e->getMessage()];
    }
  }
}
