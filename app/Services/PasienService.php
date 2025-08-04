<?php

namespace App\Services;

use App\Models\Pasien;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class PasienService
{
    public function createPasien($data)
    {
        DB::beginTransaction();
        try {
            $data['id'] = Str::uuid();
            $pasien = Pasien::create($data);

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
            return ['status' => true, 'pasien' => $pasien];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Gagal menambah pasien: ' . $e->getMessage()];
        }
    }

    public function updatePasien(Pasien $pasien, $data)
    {
        DB::beginTransaction();
        try {
            $pasien->update($data);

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
            return ['status' => true, 'pasien' => $pasien];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Gagal mengubah pasien: ' . $e->getMessage()];
        }
    }

    public function deletePasien(Pasien $pasien)
    {
        DB::beginTransaction();
        try {
            $pasien->delete();
            DB::commit();
            return ['status' => true];
        } catch (QueryException $e) {
            DB::rollback();
            if ($e->getCode() === '23000') {
                return ['status' => false, 'message' => 'Gagal menghapus pasien: Pasien ini masih memiliki data terkait.'];
            }
            return ['status' => false, 'message' => 'Gagal menghapus pasien: ' . $e->getMessage()];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Gagal menghapus pasien: ' . $e->getMessage()];
        }
    }

    public function editPasien(Pasien $pasien)
    {
        try {
            return ['status' => true, 'pasien' => $pasien];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Gagal mendapatkan data pasien ' . $e->getMessage()];
        }
    }

    public function getPasienQuery()
    {
        try {
            return Pasien::select(
                'id',
                'nama_pasien',
                'nik',
                'jenis_kelamin',
                'tanggal_lahir',
                'no_hp',
                'alamat',
                'email_pasien',
                'created_at',
            );
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Gagal mendapatkan data pasien ' . $e->getMessage()];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Gagal mendapatkan data pasien ' . $e->getMessage()];
        }
    }

    public function searchPasiens($query, $search)
    {
        try {
            return $query->where(function ($q) use ($search) {
                $q->where('pasien.nama_pasien', 'like', "%{$search}%")
                    ->orWhere('pasien.nik', 'like', "%{$search}%")
                    ->orWhere('pasien.email_pasien', 'like', "%{$search}%")
                    ->orWhere('pasien.no_hp', 'like', "%{$search}%")
                    ->orWhere('pasien.alamat', 'like', "%{$search}%");
            });
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Gagal mencari data pasien: ' . $e->getMessage()];
        }
    }
}
