<?php

namespace App\DataTables;

use App\Models\Dokter;
use App\Services\JanjiTemuService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JanjiTemuDataTables
{
  protected $janjiTemuService;

  public function __construct(JanjiTemuService $janjiTemuService)
  {
    $this->janjiTemuService = $janjiTemuService;
  }

  public function getData(Request $request)
  {
    $query = $this->janjiTemuService->getJanjiTemuQuery();

    $userId = Auth::user()->id;
    $dokterId = DB::table('dokter')->where('id_user', $userId)->value('id');
    if (Auth::user()->hasRole('dokter')) {
      $query->where('ruangan.id_dokter', $dokterId);
    }

    if ($search = $request->input('search.value')) {
      $query = $this->janjiTemuService->searchJanjiTemus($query, $search);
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
      'data' => $data->map(function ($janjiTemu, $index) use ($start) {
        Carbon::setLocale('id');
        return [
          'iteration' => $start + $index + 1,
          'id' => $janjiTemu->id,
          'tanggal' => Carbon::parse($janjiTemu->tanggal)->translatedFormat('j F Y'),
          'keterangan' => $janjiTemu->keterangan,
          'status_verif' => $janjiTemu->status_verif,
          'nama_pasien' => $janjiTemu->nama_pasien,
          'nama_ruangan' => $janjiTemu->nama_ruangan,
          'jam_awal' => Carbon::parse($janjiTemu->jam_awal)->format('H:i'),
          'jam_akhir' => Carbon::parse($janjiTemu->jam_akhir)->format('H:i'),
          'nama_dokter' => $janjiTemu->nama_dokter,
          'actions' => $this->getActions($janjiTemu),
        ];
      }),
    ];
  }

  protected function getActions($janjiTemu)
  {
    $detailButton = auth()->user()->can('janji-temu.show', $janjiTemu) ? '
            <button class="btn btn-warning btn-sm me-2 show-button" data-id="' . $janjiTemu->id . '">Detail</button>' : '';
    // Tombol Verifikasi dan Tolak hanya muncul jika status_verif adalah "Belum Verifikasi"
    if ($janjiTemu->status_verif == 'Belum Verifikasi') {
      $setujuVerifButton = auth()->user()->can('janji-temu.verif', $janjiTemu) ? '
            <button class="btn btn-success btn-sm me-2 setuju-verif-button" data-id="' . $janjiTemu->id . '">Verifikasi</button>' : '';
      $tolakVerifButton = auth()->user()->can('janji-temu.verif', $janjiTemu) ? '
            <button class="btn btn-danger btn-sm tolak-verif-button" data-id="' . $janjiTemu->id . '">Tolak</button>' : '';
    } else {
      // Jika sudah diverifikasi atau ditolak, tidak ada tombol Verifikasi dan Tolak
      $setujuVerifButton = '';
      $tolakVerifButton = '';
    }
    return '<div class="text-center">' . $detailButton . $setujuVerifButton . $tolakVerifButton . '</div>';
  }
}
