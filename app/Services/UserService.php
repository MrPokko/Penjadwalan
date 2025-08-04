<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;

class UserService
{
    public function createUser($data)
    {
        DB::beginTransaction();
        try {
            $data['password'] = Hash::make($data['password']);
            $data['id'] = Str::uuid();
            $user = User::create($data);

            $role = Role::findById($data['role'])->name;

            $userRole = User::where('id', $data['id'])->first();
            $userRole->assignRole($role);

            DB::commit();
            return ['status' => true, 'user' => $user];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Failed to create user: ' . $e->getMessage()];
        }
    }

    public function updateUser(User $user, $data)
    {
        DB::beginTransaction();
        try {
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);

            $role = Role::findById($data['role'])->name;
            $user->syncRoles([$role]);

            DB::commit();
            return ['status' => true, 'user' => $user];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Failed to update user: ' . $e->getMessage()];
        }
    }

    public function deleteUser(User $user)
    {
        DB::beginTransaction();
        try {
            $user->delete();
            DB::commit();
            return ['status' => true];
        } catch (QueryException $e) {
            DB::rollback();
            if ($e->getCode() === '23000') {
                return ['status' => false, 'message' => 'Failed to delete user: This user has related data that cannot be deleted.'];
            }
            return ['status' => false, 'message' => 'Failed to delete user: ' . $e->getMessage()];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Failed to delete user: ' . $e->getMessage()];
        }
    }

    public function editUser(User $user)
    {
        try {
            $user->load('roles:id,name');
            $user->role_id = $user->roles->first() ? $user->roles->first()->id : null;
            return ['status' => true, 'user' => $user];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Failed to retrieve user data: ' . $e->getMessage()];
        }
    }

    public function getUserQuery()
    {
        try {
            return User::with('roles')
                ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                ->select('users.*');
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Failed to retrieve user data: ' . $e->getMessage()];
        }
    }

    public function searchUsers($query, $search)
    {
        try {
            return $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.created_at', 'like', "%{$search}%")
                    ->orWhere('users.updated_at', 'like', "%{$search}%")
                    ->orWhere('roles.name', 'like', "%{$search}%");
            });
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Failed to search for user: ' . $e->getMessage()];
        }
    }

    public function registerUser($data)
    {
        DB::beginTransaction();
        try {
            $data['password'] = Hash::make($data['password']);
            $data['id'] = Str::uuid();
            $user = User::create($data);

            $userRole = User::where('id', $data['id'])->first();
            $userRole->assignRole('pasien');
            $pasienService = new PasienService();
            $pasienData = [
                'id_user' => $data['id'],
                'nama_pasien' => $data['name'],
                'nik' => $data['nik'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'],
                'email_pasien' => $data['email_pasien'],
                'no_hp' => $data['no_hp'],
            ];
            $pasienService->createPasien($pasienData);
            DB::commit();
            return ['status' => true, 'user' => $user];
        } catch (Exception $e) {
            DB::rollback();
            return ['status' => false, 'message' => 'Failed to create user: ' . $e->getMessage()];
        }
    }
}
