<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JadwalDokterRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize()
  {
    if ($this->user()->can('jadwal-dokter.create') || $this->user()->can('jadwal-dokter.edit')) {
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
    $jadwalDokterId = $this->route('jadwal_dokter') ? $this->route('jadwal_dokter')->id : null;
    $rules = [
      'jam_awal' => 'required|date_format:H:i',
      'jam_akhir' => 'required|date_format:H:i|after:jam_awal',
      'maksimal_pasien' => 'required|numeric|min:1',
      'status' => 'required|in:Aktif,Tidak Aktif',
      'id_ruangan' => 'required|exists:ruangan,id',
    ];

    return $rules;
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
      'jam_awal.required' => 'Jam Awal wajib diisi',
      'jam_awal.date_format' => 'Jam Awal harus berupa waktu',
      'jam_akhir.required' => 'Jam Akhir wajib diisi',
      'jam_akhir.date_format' => 'Jam Akhir harus berupa waktu',
      'jam_akhir.after' => 'Jam Akhir harus setelah Jam Awal',
      'maksimal_pasien.required' => 'Maksimal Pasien wajib diisi',
      'maksimal_pasien.numeric' => 'Maksimal Pasien harus berupa angka',
      'maksimal_pasien.min' => 'Maksimal Pasien minimal adalah 1',
      'status.required' => 'Status wajib diisi',
      'status.in' => 'Status harus berupa Aktif atau Tidak Aktif',
      'id_ruangan.required' => 'Ruangan wajib diisi',
      'id_ruangan.exists' => 'Ruangan tidak terdaftar',
    ];
  }
}
