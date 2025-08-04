<?php

namespace App\Http\Controllers;

use App\DataTables\PasienDataTables;
use App\Http\Requests\PasienRequest;
use App\Models\Pasien;
use App\Services\PasienService;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;

class PasienController extends Controller implements HasMiddleware
{
  protected $pasienService;
  protected $pasienDataTable;

  public static function middleware(): array
  {
    return [
      'auth',
      'verified',
      new Middleware(PermissionMiddleware::using('pasien.index'), only: ['index']),
      new Middleware(PermissionMiddleware::using('pasien.create'), only: ['store']),
      new Middleware(PermissionMiddleware::using('pasien.edit'), only: ['edit', 'update']),
      new Middleware(PermissionMiddleware::using('pasien.delete'), only: ['destroy']),
    ];
  }

  public function __construct(PasienService $pasienService, PasienDataTables $pasienDataTable)
  {
    $this->pasienService = $pasienService;
    $this->pasienDataTable = $pasienDataTable;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return response()->json($this->pasienDataTable->getData($request));
    }

    return view('backend.pasien.index');
  }

  public function create()
  {
    // Tidak digunakan
  }

  public function store(PasienRequest $request)
  {
    $result = $this->pasienService->createPasien($request->all());
    if ($result['status']) {
      LogAktivitas::log('Menambah data pasien', $request->path(), null, $result['pasien'], $request->user() ? $request->user()->id : null);
      return response()->json(['success' => true, 'message' => 'Pasien sukses ditambahkan']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function edit(Pasien $pasien)
  {
    $result = $this->pasienService->editPasien($pasien);
    if ($result['status']) {
      return response()->json($result['pasien']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function update(PasienRequest $request, Pasien $pasien)
  {
    if ($request->has('tanggal_lahir')) {
      $request->merge(['tanggal_lahir' => date('Y-m-d', strtotime($request->tanggal_lahir))]);
    }

    $result = $this->pasienService->updatePasien($pasien, $request->all());
    if ($result['status']) {
      LogAktivitas::log('Mengubah data pasien', $request->path(), $result['pasien'], $request->all(), Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Pasien sukses diubah']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function destroy(Pasien $pasien)
  {
    $result = $this->pasienService->deletePasien($pasien);
    if ($result['status']) {
      LogAktivitas::log('Menghapus data pasien', request()->path(), $pasien, null, Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Pasien berhasil dihapus']);
    }
    if (strpos($result['message'], 'Gagal menghapus pasien: Pasien ini masih memiliki data terkait.') !== false) {
      return response()->json(['success' => false, 'message' => $result['message']], 400);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function data()
  {
    $pasien = Pasien::all();
    return response()->json($pasien);
  }
}
