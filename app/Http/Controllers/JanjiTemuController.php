<?php

namespace App\Http\Controllers;

use App\DataTables\JanjiTemuDataTables;
use App\Http\Requests\JanjiTemuRequest;
use App\Models\JanjiTemu;
use App\Services\JanjiTemuService;
use App\StoreClass\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\PermissionMiddleware;

class JanjiTemuController extends Controller implements HasMiddleware
{
  protected $janjiTemuService;
  protected $janjiTemuDataTable;

  public static function middleware(): array
  {
    return [
      'auth',
      'verified',
      new Middleware(PermissionMiddleware::using('janji-temu.index'), only: ['index']),
      new Middleware(PermissionMiddleware::using('janji-temu.show'), only: ['show']),
      new Middleware(PermissionMiddleware::using('janji-temu.verif'), only: ['verif']),
    ];
  }

  public function __construct(JanjiTemuService $janjiTemuService, JanjiTemuDataTables $janjiTemuDataTable)
  {
    $this->janjiTemuService = $janjiTemuService;
    $this->janjiTemuDataTable = $janjiTemuDataTable;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return response()->json($this->janjiTemuDataTable->getData($request));
    }

    return view('backend.janji-temu.index');
  }

  public function show($id)
  {
    $result = $this->janjiTemuService->showJanjiTemu($id);
    if ($result['status']) {
      return response()->json($result['janji_temu']);
    }
    return response()->json(['success' => false, 'message' => $result['message']], 500);
  }

  public function verif(Request $request, $id)
  {
      // Ambil data janji_temu berdasarkan ID
      $janjiTemu = JanjiTemu::findOrFail($id);

      // Validasi status yang dikirim
      $validStatuses = ['Belum Verifikasi', 'Sudah Verifikasi', 'Ditolak'];

      if (!in_array($request->status_verif, $validStatuses)) {
          return response()->json(['success' => false, 'message' => 'Status verifikasi tidak valid'], 422);
      }

      // Panggil service untuk melakukan verifikasi
      $result = $this->janjiTemuService->verifJanjiTemu($janjiTemu, $request->status_verif);

      if ($result['status']) {
          LogAktivitas::log('Mengubah status verifikasi janji temu', $request->path(), $result['janji_temu'], $request->all(), Auth::user()->id);
          return response()->json(['success' => true, 'message' => 'Status verifikasi janji temu berhasil diubah']);
      }

      return response()->json(['success' => false, 'message' => $result['message']], 500);
  }


  public function data()
  {
    $janjiTemu = JanjiTemu::all();
    return response()->json($janjiTemu);
  }
}

