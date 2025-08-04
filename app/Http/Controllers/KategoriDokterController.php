<?php

namespace App\Http\Controllers;

use App\DataTables\KategoriDokterDataTables;
use App\Http\Requests\KategoriDokterRequest;
use App\Models\KategoriDokter;
use App\Services\KategoriDokterService;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;

class KategoriDokterController extends Controller implements HasMiddleware
{
  protected $kategoriDokterService;
  protected $kategoriDokterDataTable;

  public static function middleware(): array
  {
    return [
      'auth',
      'verified',
      new Middleware(PermissionMiddleware::using('kategori-dokter.index'), only: ['index']),
      new Middleware(PermissionMiddleware::using('kategori-dokter.create'), only: ['store']),
      new Middleware(PermissionMiddleware::using('kategori-dokter.edit'), only: ['edit', 'update']),
      new Middleware(PermissionMiddleware::using('kategori-dokter.delete'), only: ['destroy']),
    ];
  }

  public function __construct(KategoriDokterService $kategoriDokterService, KategoriDokterDataTables $kategoriDokterDataTable)
  {
    $this->kategoriDokterService = $kategoriDokterService;
    $this->kategoriDokterDataTable = $kategoriDokterDataTable;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return response()->json($this->kategoriDokterDataTable->getData($request));
    }

    return view('backend.kategori-dokter.index');
  }

  public function store(KategoriDokterRequest $request)
  {
    $result = $this->kategoriDokterService->createKategoriDokter($request->all());
    if ($result['status']) {
      LogAktivitas::log('Menambah data kategori dokter', $request->path(), null, $result['kategori_dokter'], Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Kategori dokter sukses ditambahkan']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function edit(KategoriDokter $kategoriDokter)
  {
    $result = $this->kategoriDokterService->editKategoriDokter($kategoriDokter);
    if ($result['status']) {
      return response()->json($result['kategori_dokter']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function update(KategoriDokterRequest $request, KategoriDokter $kategoriDokter)
  {
    $result = $this->kategoriDokterService->updateKategoriDokter($kategoriDokter, $request->all());
    if ($result['status']) {
      LogAktivitas::log('Mengubah data Kategori dokter', $request->path(), $result['kategori_dokter'], $request->all(), Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Kategori dokter sukses diubah']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function destroy(KategoriDokter $kategoriDokter)
  {
    $result = $this->kategoriDokterService->deleteKategoriDokter($kategoriDokter);
    if ($result['status']) {
      LogAktivitas::log('Menghapus data Kategori dokter', request()->path(), $kategoriDokter, null, Auth::user()->id);
      return response()->json(['success' => true, 'message' => 'Kategori dokter berhasil dihapus']);
    }
    if (strpos($result['message'], 'Gagal menghapus kategori dokter: Kategori dokter ini masih memiliki data terkait.') !== false) {
      return response()->json(['success' => false, 'message' => $result['message']], 400);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function data()
  {
    $kategoriDokter = KategoriDokter::all();
    return response()->json($kategoriDokter);
  }
}