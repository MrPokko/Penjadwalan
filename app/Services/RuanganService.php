<?php

namespace App\Services;

use App\Models\Ruangan;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class RuanganService
{
  public function createRuangan($data)
  {
    DB::beginTransaction();
    try {
      $data['id'] = Str::uuid();
      $ruangan = Ruangan::create($data);

      DB::commit();
      return ['status' => true, 'ruangan' => $ruangan];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menambah ruangan : ' . $e->getMessage()];
    }
  }

  public function updateRuangan(Ruangan $ruangan, $data)
  {
    DB::beginTransaction();
    try {
      $ruangan->update($data);

      DB::commit();
      return ['status' => true, 'ruangan' => $ruangan];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal mengubah ruangan : ' . $e->getMessage()];
    }
  }

  public function deleteRuangan(Ruangan $ruangan)
  {
    DB::beginTransaction();
    try {
      $ruangan->delete();
      DB::commit();
      return ['status' => true];
    } catch (QueryException $e) {
      DB::rollback();
      if ($e->getCode() === '23000') {
        return ['status' => false, 'message' => 'Gagal menghapus ruangan:  Ruangan ini masih memiliki data terkait.'];
      }
      return ['status' => false, 'message' => 'Gagal menghapus ruangan : ' . $e->getMessage()];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menghapus ruangan : ' . $e->getMessage()];
    }
  }

  public function editRuangan(Ruangan $ruangan)
  {
    try {
      return ['status' => true, 'ruangan' => $ruangan];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data ruangan ' . $e->getMessage()];
    }
  }

  public function getRuanganQuery()
  {
    try {
      return DB::table('ruangan')
        ->select(
          'ruangan.id',
          'ruangan.nama_ruangan',
          'ruangan.id_dokter',
          'dokter.nama_dokter',
        )
        ->leftJoin('dokter', 'ruangan.id_dokter', '=', 'dokter.id');
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data ruangan : ' . $e->getMessage()];
    }
  }

  public function searchRuangans($query, $search)
  {
    try {
      return $query->where(function ($q) use ($search) {
        $q->where('ruangan.nama_ruangan', 'like', "%{$search}%")
          ->orWhere('dokter.nama_dokter', 'like', "%{$search}%");
      });
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mencari data ruangan : ' . $e->getMessage()];
    }
  }
}