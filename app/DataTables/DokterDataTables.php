<?php

namespace App\DataTables;

use App\Services\DokterService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DokterDataTables
{
  protected $dokterService;

  public function __construct(DokterService $dokterService)
  {
    $this->dokterService = $dokterService;
  }

  public function getData(Request $request)
  {
    $query = $this->dokterService->getDokterQuery();

    if ($search = $request->input('search.value')) {
      $query = $this->dokterService->searchDokters($query, $search);
    }

    $totalRecords = $query->count();

    if ($order = $request->input('order.0')) {
      $columnIndex = $order['column'];
      $columnName = $request->input("columns.{$columnIndex}.data");
      $direction = $order['dir'];

      if ($columnName == 'kategori_dokter') {
        $query->orderBy('kategori_dokter.kategori_dokter', $direction);
      } elseif ($columnName != 'iteration') {
        $query->orderBy($columnName, $direction);
      }
    }

    $totalFiltered = $query->count();
    $length = $request->input('length');
    $start = $request->input('start');
    $query->skip($start)->take($length);

    $data = $query->get();

    return [
      'draw' => intval($request->input('draw')),
      'recordsTotal' => $totalRecords,
      'recordsFiltered' => $totalFiltered,
      'data' => $data->map(function ($dokter, $index) use ($start) {
        Carbon::setLocale('id');
        return [
          'iteration' => $start + $index + 1,
          'nama_dokter' => $dokter->nama_dokter,
          'kategori_dokter' => $dokter->kategori_dokter,
          'deskripsi' => $dokter->deskripsi,
          'actions' => $this->getActions($dokter),
        ];
      }),
    ];
  }

  protected function getActions($dokter)
  {

    $editButton = auth()->user()->can('dokter.edit', $dokter) ? '
            <button class="btn btn-warning btn-sm me-2 edit-button" data-id="' . $dokter->id . '">Ubah</button>' : '';
    $deleteButton = auth()->user()->can('dokter.delete', $dokter) ? '
            <button class="btn btn-danger btn-sm delete-button" data-id="' . $dokter->id . '">Hapus</button>' : '';

    return '<div class="text-center">' . $editButton . $deleteButton . '</div>';
  }
}
