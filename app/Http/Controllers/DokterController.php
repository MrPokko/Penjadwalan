<?php

namespace App\Http\Controllers;

use App\DataTables\DokterDataTables;
use App\Http\Requests\DokterRequest;
use App\Models\Dokter;
use App\Services\DokterService;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;

class DokterController extends Controller implements HasMiddleware
{
  protected $dokterService;
  protected $dokterDataTable;

  public static function middleware(): array
  {
    return [
      'auth',
      'verified',
      new Middleware(PermissionMiddleware::using('dokter.index'), only: ['index']),
      new Middleware(PermissionMiddleware::using('dokter.create'), only: ['store']),
      new Middleware(PermissionMiddleware::using('dokter.edit'), only: ['edit', 'update']),
      new Middleware(PermissionMiddleware::using('dokter.delete'), only: ['destroy']),
    ];
  }

  public function __construct(DokterService $dokterService, DokterDataTables $dokterDataTable)
  {
    $this->dokterService = $dokterService;
    $this->dokterDataTable = $dokterDataTable;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return response()->json($this->dokterDataTable->getData($request));
    }

    return view('backend.dokter.index');
  }

  public function store(DokterRequest $request)
  {
    $result = $this->dokterService->createDokter($request->all());
    if ($result['status']) {
      LogAktivitas::log('Menambah data dokter', $request->path(), null, $result['dokter'], Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Dokter sukses ditambahkan']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function edit(Dokter $dokter)
  {
    $result = $this->dokterService->editDokter($dokter);
    if ($result['status']) {
      return response()->json($result['dokter']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function update(DokterRequest $request, Dokter $dokter)
  {
    $result = $this->dokterService->updateDokter($dokter, $request->all());
    if ($result['status']) {
      LogAktivitas::log('Mengubah data dokter', $request->path(), $result['dokter'], $request->all(), Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Dokter sukses diubah']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function destroy(Dokter $dokter)
  {
    $result = $this->dokterService->deleteDokter($dokter);
    if ($result['status']) {
      LogAktivitas::log('Menghapus data dokter', request()->path(), $dokter, null, Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Dokter berhasil dihapus']);
    }
    if (strpos($result['message'], 'Gagal menghapus dokter: dokter ini masih memiliki data terkait.') !== false) {
      return response()->json(['success' => false, 'message' => $result['message']], 400);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function data()
  {
    $dokter = Dokter::all();
    return response()->json($dokter);
  }

  public function getDokterFilter($id)
  {
    $dokter = Dokter::select(
      'dokter.id',
      'dokter.nama_dokter',
      'dokter.id_kategori_dokter',
      'ruangan.id as id_ruangan',
      'jadwal_dokter.id as id_jadwal_dokter',
      'jadwal_dokter.jam_awal',
      'jadwal_dokter.jam_akhir',
    )
      ->leftJoin('ruangan', 'dokter.id', '=', 'ruangan.id_dokter')
      ->leftJoin('jadwal_dokter', 'ruangan.id', '=', 'jadwal_dokter.id_ruangan')
      ->where('dokter.id_kategori_dokter', $id)
      ->get();


    foreach ($dokter as $d) {
      $d->jam_awal = date('H:i', strtotime($d->jam_awal));
      $d->jam_akhir = date('H:i', strtotime($d->jam_akhir));
    }
    return response()->json($dokter);
  }
}
