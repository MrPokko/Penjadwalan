<?php

namespace App\Services;

use App\Models\Dokter;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class DokterService
{
  public function createDokter($data)
  {
    DB::beginTransaction();
    try {
      $data['id'] = Str::uuid();
      $dokter = Dokter::create($data);

      if ($data['id_user'] != null) {
        $pasienRole = User::where('id', $data['id_user'])->first();

        if ($pasienRole->hasRole('pasien')) {
          $pasienRole->removeRole('pasien');
        } else if ($pasienRole->hasRole('dokter')) {
          $pasienRole->removeRole('dokter');
        }

        $pasienRole->assignRole('pasien');
      } else {
        $data['id_user'] = null;
      }

      DB::commit();
      return ['status' => true, 'dokter' => $dokter];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menambah dokter : ' . $e->getMessage()];
    }
  }

  public function updateDokter(Dokter $dokter, $data)
  {
    DB::beginTransaction();
    try {
      $dokter->update($data);

      if ($data['id_user'] != null) {
        $dokterRole = User::where('id', $data['id_user'])->first();

        if ($dokterRole->hasRole('pasien')) {
          $dokterRole->removeRole('pasien');
        } else if ($dokterRole->hasRole('dokter')) {
          $dokterRole->removeRole('dokter');
        }

        $dokterRole->assignRole('pasien');
      } else {
        $data['id_user'] = null;
      }

      DB::commit();
      return ['status' => true, 'dokter' => $dokter];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal mengubah dokter : ' . $e->getMessage()];
    }
  }

  public function deleteDokter(Dokter $dokter)
  {
    DB::beginTransaction();
    try {
      $dokter->delete();
      DB::commit();
      return ['status' => true];
    } catch (QueryException $e) {
      DB::rollback();
      if ($e->getCode() === '23000') {
        return ['status' => false, 'message' => 'Gagal menghapus dokter:  Dokter ini masih memiliki data terkait.'];
      }
      return ['status' => false, 'message' => 'Gagal menghapus dokter : ' . $e->getMessage()];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menghapus dokter : ' . $e->getMessage()];
    }
  }

  public function editDokter(Dokter $dokter)
  {
    try {
      return ['status' => true, 'dokter' => $dokter];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data dokter ' . $e->getMessage()];
    }
  }

  public function getDokterQuery()
  {
    try {
      return DB::table('dokter')
        ->select(
          'dokter.id',
          'dokter.nama_dokter',
          'dokter.deskripsi',
          'dokter.id_kategori_dokter',
          'kategori_dokter.kategori_dokter',
        )
        ->leftJoin('kategori_dokter', 'dokter.id_kategori_dokter', '=', 'kategori_dokter.id');
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data dokter : ' . $e->getMessage()];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data dokter : ' . $e->getMessage()];
    }
  }

  public function searchDokters($query, $search)
  {
    try {
      return $query->where(function ($q) use ($search) {
        $q->where('dokter.nama_dokter', 'like', "%{$search}%")
          ->orWhere('dokter.deskripsi', 'like', "%{$search}%")
          ->orWhere('kategori_dokter.kategori_dokter', 'like', "%{$search}%");
      });
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mencari data dokter : ' . $e->getMessage()];
    }
  }
}