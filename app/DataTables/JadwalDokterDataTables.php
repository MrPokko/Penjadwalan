<?php

namespace App\DataTables;

use App\Services\JadwalDokterService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class JadwalDokterDataTables
{
  protected $jadwalDokterService;

  public function __construct(JadwalDokterService $jadwalDokterService)
  {
    $this->jadwalDokterService = $jadwalDokterService;
  }

  public function getData(Request $request)
  {

    $query = $this->jadwalDokterService->getJadwalDokterQuery();

    $userId = Auth::user()->id;
    $dokterId = DB::table('dokter')->where('id_user', $userId)->value('id');
    if (Auth::user()->hasRole('dokter')) {
      $query->where('ruangan.id_dokter', $dokterId);
    }

    if ($search = $request->input('search.value')) {
      $query = $this->jadwalDokterService->searchJadwalDokters($query, $search);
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
      'data' => $data->map(function ($jadwalDokter, $index) use ($start) {
        Carbon::setLocale('id');
        return [
          'iteration' => $start + $index + 1,
          'id' => $jadwalDokter->id,
          'nama_dokter' => $jadwalDokter->nama_dokter,
          'jam_awal' => Carbon::parse($jadwalDokter->jam_awal)->format('H:i'),
          'jam_akhir' => Carbon::parse($jadwalDokter->jam_akhir)->format('H:i'),
          'nama_ruangan' => $jadwalDokter->nama_ruangan,
          'maksimal_pasien' => $jadwalDokter->maksimal_pasien,
          'status' => $jadwalDokter->status,
          'actions' => $this->getActions($jadwalDokter),
        ];
      }),
    ];
  }

  protected function getActions($jadwalDokter)
  {
    $editButton = auth()->user()->can('jadwal-dokter.edit', $jadwalDokter) ? '
            <button class="btn btn-warning btn-sm me-2 edit-button" data-id="' . $jadwalDokter->id . '">Ubah</button>' : '';
    $deleteButton = auth()->user()->can('jadwal-dokter.delete', $jadwalDokter) ? '
            <button class="btn btn-danger btn-sm delete-button" data-id="' . $jadwalDokter->id . '">Hapus</button>' : '';
    return '<div class="text-center">' . $editButton . $deleteButton . '</div>';
  }
}
