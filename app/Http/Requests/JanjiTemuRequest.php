<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JanjiTemuRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize()
  {
    if ($this->user()->can('janji-temu.show') || $this->user()->can('janji-temu.verif')) {
      return true;
    } else {
      return false;
    }
  }

  /**
   * Get the validation rules that apply to the request.
   */
  public function rules()
  {
    $janjiTemuId = $this->route('janji_temu') ? $this->route('janji_temu')->id : null;
    $rules = [
        tanggal => 'required|date',
        keterangan => 'nullable|string|max:255',
        status_verif => 'required|in:Belum Verifikasi,Sudah Verifikasi,Ditolak',
        id_pasien => 'required|exists:pasien,id',
        id_jadwal_dokter => 'required|exists:jadwal_dokter,id',
    ];

    return $rules;
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
        'tanggal.required' => 'Tanggal wajib diisi',
        'tanggal.date' => 'Tanggal harus berupa tanggal',
        'keterangan.string' => 'Keterangan harus berupa string',
        'keterangan.max' => 'Keterangan maksimal 255 karakter',
        'status_verif.required' => 'Status Verifikasi wajib diisi',
        'status_verif.in' => 'Status Verifikasi harus berupa Belum Verifikasi, Sudah Verifikasi, atau Ditolak',
        'id_pasien.required' => 'Pasien wajib diisi',
        'id_pasien.exists' => 'Pasien tidak ditemukan',
        'id_jadwal_dokter.required' => 'Jadwal Dokter wajib diisi',
        'id_jadwal_dokter.exists' => 'Jadwal Dokter tidak ditemukan',
    ];
  }
}
