<?php

namespace App\Services;

use App\Models\KategoriDokter;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class KategoriDokterService
{
  public function createKategoriDokter($data)
  {
    DB::beginTransaction();
    try {
      $data['id'] = Str::uuid();
      $kategoriDokter = KategoriDokter::create($data);

      DB::commit();
      return ['status' => true, 'kategori_dokter' => $kategoriDokter];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menambah kategori dokter : ' . $e->getMessage()];
    }
  }

  public function updateKategoriDokter(KategoriDokter $kategoriDokter, $data)
  {
    DB::beginTransaction();
    try {
      $kategoriDokter->update($data);

      DB::commit();
      return ['status' => true, 'kategori_dokter' => $kategoriDokter];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal mengubah kategori dokter : ' . $e->getMessage()];
    }
  }

  public function deleteKategoriDokter(KategoriDokter $kategoriDokter)
  {
    DB::beginTransaction();
    try {
      $kategoriDokter->delete();
      DB::commit();
      return ['status' => true];
    } catch (QueryException $e) {
      DB::rollback();
      if ($e->getCode() === '23000') {
        return ['status' => false, 'message' => 'Gagal menghapus kategori dokter: Kategori Dokter ini masih memiliki data terkait.'];
      }
      return ['status' => false, 'message' => 'Gagal menghapus kategori dokter : ' . $e->getMessage()];
    } catch (Exception $e) {
      DB::rollback();
      return ['status' => false, 'message' => 'Gagal menghapus kategori dokter : ' . $e->getMessage()];
    }
  }

  public function editKategoriDokter(KategoriDokter $kategoriDokter)
  {
    try {
      return ['status' => true, 'kategori_dokter' => $kategoriDokter];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data kategori dokter ' . $e->getMessage()];
    }
  }

  public function getKategoriDokterQuery()
  {
    try {
      return KategoriDokter::select(
        'id',
        'kategori_dokter',
      );
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data kategori dokter : ' . $e->getMessage()];
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mendapatkan data kategori dokter : ' . $e->getMessage()];
    }
  }

  public function searchKategoriDokters($query, $search)
  {
    try {
      return $query->where(function ($q) use ($search) {
        $q->where('kategori_dokter.kategori_dokter', 'like', "%{$search}%");
      });
    } catch (Exception $e) {
      return ['status' => false, 'message' => 'Gagal mencari data kategori dokter : ' . $e->getMessage()];
    }
  }
}