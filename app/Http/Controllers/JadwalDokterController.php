<?php

namespace App\Http\Controllers;

use App\DataTables\JadwalDokterDataTables;
use App\Http\Requests\JadwalDokterRequest;
use App\Models\JadwalDokter;
use App\Services\JadwalDokterService;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;

class JadwalDokterController extends Controller implements HasMiddleware
{
  protected $jadwalDokterService;
  protected $jadwalDokterDataTable;

  public static function middleware(): array
  {
    return [
      'auth',
      'verified',
      new Middleware(PermissionMiddleware::using('jadwal-dokter.index'), only: ['index']),
      new Middleware(PermissionMiddleware::using('jadwal-dokter.create'), only: ['store']),
      new Middleware(PermissionMiddleware::using('jadwal-dokter.edit'), only: ['edit', 'update']),
      new Middleware(PermissionMiddleware::using('jadwal-dokter.delete'), only: ['destroy']),
    ];
  }

  public function __construct(JadwalDokterService $jadwalDokterService, JadwalDokterDataTables $jadwalDokterDataTable)
  {
    $this->jadwalDokterService = $jadwalDokterService;
    $this->jadwalDokterDataTable = $jadwalDokterDataTable;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return response()->json($this->jadwalDokterDataTable->getData($request));
    }

    return view('backend.jadwal-dokter.index');
  }

  public function store(JadwalDokterRequest $request)
  {
    $result = $this->jadwalDokterService->createJadwalDokter($request->all());
    if ($result['status']) {
      LogAktivitas::log('Menambah data jadwal dokter', $request->path(), null, $result['jadwal_dokter'], Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Jadwal dokter sukses ditambahkan']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function edit(JadwalDokter $jadwalDokter)
  {
    $result = $this->jadwalDokterService->editJadwalDokter($jadwalDokter);
    if ($result['status']) {
      return response()->json($result['jadwal_dokter']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function update(JadwalDokterRequest $request, JadwalDokter $jadwalDokter)
  {
    if ($request->has('jam_awal')) {
        $request->merge(['jam_awal' => date('H:i', strtotime($request->jam_awal))]);
      }
    if ($request->has('jam_akhir')) {
        $request->merge(['jam_akhir' => date('H:i', strtotime($request->jam_akhir))]);
      }

    $result = $this->jadwalDokterService->updateJadwalDokter($jadwalDokter, $request->all());
    if ($result['status']) {
      LogAktivitas::log('Mengubah data Jadwal dokter', $request->path(), $result['jadwal_dokter'], $request->all(), Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Jadwal dokter sukses diubah']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function destroy(JadwalDokter $jadwalDokter)
  {
    $result = $this->jadwalDokterService->deleteJadwalDokter($jadwalDokter);
    if ($result['status']) {
      LogAktivitas::log('Menghapus data jadwal dokter', request()->path(), $jadwalDokter, null, Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Jadwal dokter berhasil dihapus']);
    }
    if (strpos($result['message'], 'Gagal menghapus jadwal dokter: Jadwal dokter ini masih memiliki data terkait.') !== false) {
      return response()->json(['success' => false, 'message' => $result['message']], 400);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function data()
  {
    $jadwalDokter = JadwalDokter::all();
    return response()->json($jadwalDokter);
  }
  
}
