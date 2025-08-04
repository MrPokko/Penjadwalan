<?php

namespace App\DataTables;

use App\Services\KategoriDokterService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KategoriDokterDataTables
{
  protected $kategoriDokterService;

  public function __construct(KategoriDokterService $kategoriDokterService)
  {
    $this->kategoriDokterService = $kategoriDokterService;
  }

  public function getData(Request $request)
  {
    $query = $this->kategoriDokterService->getKategoriDokterQuery();

    if ($search = $request->input('search.value')) {
      $query = $this->kategoriDokterService->searchKategoriDokters($query, $search);
    }

    $totalRecords = $query->count();

    if ($order = $request->input('order.0')) {
      $columnIndex = $order['column'];
      $columnName = $request->input("columns.{$columnIndex}.data");
      $direction = $order['dir'];

      if ($columnName != 'iteration') {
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
      'data' => $data->map(function ($kategoriDokter, $index) use ($start) {
        Carbon::setLocale('id');
        return [
          'iteration' => $start + $index + 1,
          'id' => $kategoriDokter->id,
          'kategori_dokter' => $kategoriDokter->kategori_dokter,
          'actions' => $this->getActions($kategoriDokter),
        ];
      }),
    ];
  }

  protected function getActions($kategoriDokter)
  {
    $editButton = auth()->user()->can('kategori-dokter.edit', $kategoriDokter) ? '
            <button class="btn btn-warning btn-sm me-2 edit-button" data-id="' . $kategoriDokter->id . '">Ubah</button>' : '';
    $deleteButton = auth()->user()->can('kategori-dokter.delete', $kategoriDokter) ? '
            <button class="btn btn-danger btn-sm delete-button" data-id="' . $kategoriDokter->id . '">Hapus</button>' : '';
    return '<div class="text-center">' . $editButton . $deleteButton . '</div>';
  }
}