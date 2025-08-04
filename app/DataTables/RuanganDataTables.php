<?php

namespace App\DataTables;

use App\Services\RuanganService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RuanganDataTables
{
  protected $ruanganService;

  public function __construct(RuanganService $ruanganService)
  {
    $this->ruanganService = $ruanganService;
  }

  public function getData(Request $request)
  {
    $query = $this->ruanganService->getRuanganQuery();

    if ($search = $request->input('search.value')) {
      $query = $this->ruanganService->searchRuangans($query, $search);
    }

    $totalRecords = $query->count();

    if ($order = $request->input('order.0')) {
      $columnIndex = $order['column'];
      $columnName = $request->input("columns.{$columnIndex}.data");
      $direction = $order['dir'];

      if ($columnName == 'nama_dokter') {
        $query->orderBy('dokter.nama_dokter', $direction);
      } elseif ($columnName != 'iteration') {
        $query->orderBy($columnName, $direction);
      }
    }

    if (!$request->input('order.0')) {
      $query->orderBy('ruangan.nama_ruangan', 'asc');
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
      'data' => $data->map(function ($ruangan, $index) use ($start) {
        Carbon::setLocale('id');
        return [
          'iteration' => $start + $index + 1,
          'nama_ruangan' => $ruangan->nama_ruangan,
          'nama_dokter' => $ruangan->nama_dokter,
          'actions' => $this->getActions($ruangan),
        ];
      }),
    ];
  }

  protected function getActions($ruangan)
  {

    $editButton = auth()->user()->can('ruangan.edit', $ruangan) ? '
            <button class="btn btn-warning btn-sm me-2 edit-button" data-id="' . $ruangan->id . '">Ubah</button>' : '';
    $deleteButton = auth()->user()->can('ruangan.delete', $ruangan) ? '
            <button class="btn btn-danger btn-sm delete-button" data-id="' . $ruangan->id . '">Hapus</button>' : '';

    return '<div class="text-center">' . $editButton . $deleteButton . '</div>';
  }
}
