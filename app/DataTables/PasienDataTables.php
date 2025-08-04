<?php

namespace App\DataTables;

use App\Services\PasienService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PasienDataTables
{
  protected $pasienService;

  public function __construct(PasienService $pasienService)
  {
    $this->pasienService = $pasienService;
  }

  public function getData(Request $request)
  {
    $query = $this->pasienService->getPasienQuery();

    if ($search = $request->input('search.value')) {
      $query = $this->pasienService->searchPasiens($query, $search);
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
      'data' => $data->map(function ($pasien, $index) use ($start) {
        Carbon::setLocale('id');
        return [
          'iteration' => $start + $index + 1,
          'id' => $pasien->id,
          'nama_pasien' => $pasien->nama_pasien,
          'nik' => $pasien->nik,
          'jenis_kelamin' => $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
          'tanggal_lahir' => Carbon::parse($pasien->tanggal_lahir)->translatedFormat('j F Y'),
          'no_hp' => $pasien->no_hp,
          'alamat' => $pasien->alamat,
          'email_pasien' => $pasien->email_pasien,
          'created_at' => Carbon::parse($pasien->created_at)->translatedFormat('j F Y'),
          'actions' => $this->getActions($pasien),
        ];
      }),
    ];
  }

  protected function getActions($pasien)
  {

    $editButton = auth()->user()->can('pasien.edit', $pasien) ? '
            <button class="btn btn-warning btn-sm me-2 edit-button" data-id="' . $pasien->id . '">Ubah</button>' : '';
    $deleteButton = auth()->user()->can('pasien.delete', $pasien) ? '
            <button class="btn btn-danger btn-sm delete-button" data-id="' . $pasien->id . '">Hapus</button>' : '';

    return '<div class="text-center">' . $editButton . $deleteButton . '</div>';
  }
}
