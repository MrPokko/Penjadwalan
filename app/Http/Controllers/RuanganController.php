<?php

namespace App\Http\Controllers;

use App\DataTables\RuanganDataTables;
use App\Http\Requests\RuanganRequest;
use App\Models\Ruangan;
use App\Services\RuanganService;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;

class RuanganController extends Controller implements HasMiddleware
{
  protected $ruanganService;
  protected $ruanganDataTable;

  public static function middleware(): array
  {
    return [
      'auth',
      'verified',
      new Middleware(PermissionMiddleware::using('ruangan.index'), only: ['index']),
      new Middleware(PermissionMiddleware::using('ruangan.create'), only: ['store']),
      new Middleware(PermissionMiddleware::using('ruangan.edit'), only: ['edit', 'update']),
      new Middleware(PermissionMiddleware::using('ruangan.delete'), only: ['destroy']),
    ];
  }

  public function __construct(RuanganService $ruanganService, RuanganDataTables $ruanganDataTable)
  {
    $this->ruanganService = $ruanganService;
    $this->ruanganDataTable = $ruanganDataTable;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return response()->json($this->ruanganDataTable->getData($request));
    }

    return view('backend.ruangan.index');
  }

  public function store(RuanganRequest $request)
  {
    $result = $this->ruanganService->createRuangan($request->all());
    if ($result['status']) {
      LogAktivitas::log('Menambah data ruangan', $request->path(), null, $result['ruangan'], Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Ruangan sukses ditambahkan']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function edit(Ruangan $ruangan)
  {
    $result = $this->ruanganService->editRuangan($ruangan);
    if ($result['status']) {
      return response()->json($result['ruangan']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function update(RuanganRequest $request, Ruangan $ruangan)
  {
    $result = $this->ruanganService->updateRuangan($ruangan, $request->all());
    if ($result['status']) {
      LogAktivitas::log('Mengubah data ruangan', $request->path(), $result['ruangan'], $request->all(), Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Ruangan sukses diubah']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function destroy(Ruangan $ruangan)
  {
    $result = $this->ruanganService->deleteRuangan($ruangan);
    if ($result['status']) {
      LogAktivitas::log('Menghapus data ruangan', request()->path(), $ruangan, null, Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Ruangan berhasil dihapus']);
    }
    if (strpos($result['message'], 'Gagal menghapus ruangan: ruangan ini masih memiliki data terkait.') !== false) {
      return response()->json(['success' => false, 'message' => $result['message']], 400);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function data()
  {
    $ruangan = Ruangan::all();
    return response()->json($ruangan);
  }

}
