<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasienRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize()
  {
    if ($this->user()->can('pasien.create') || $this->user()->can('pasien.edit')) {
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
    $pasienId = $this->route('pasien') ? $this->route('pasien')->id : null;
    $rules = [
      'nama_pasien' => 'required|string|max:255',
      'nik' => 'required|string|min:16|max:16',
      'jenis_kelamin' => 'required|in:L,P',
      'tanggal_lahir' => 'required|date',
      'no_hp' => 'required|string|max:15|starts_with:08',
      'alamat' => 'required|string|max:255',
      'email_pasien' => 'required|email',
      'id_user' => 'nullable|exists:users,id',
    ];

    if ($this->isMethod('post')) {
      $rules['nik'] = 'required|string|min:16|max:16|unique:pasien,nik';
      $rules['email_pasien'] = 'required|email|unique:pasien,email_pasien';
    } else {
      $rules['nik'] = 'required|string|min:16|max:16|unique:pasien,nik,' . $pasienId;
      $rules['email_pasien'] = 'required|email|unique:pasien,email_pasien,' . $pasienId;
    }

    return $rules;
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
      'nama_pasien.required' => 'Nama Pasien wajib diisi',
      'nama_pasien.string' => 'Nama Pasien harus berupa string',
      'nama_pasien.max' => 'Nama Pasien tidak boleh melebihi 255 karakter',
      'nik.required' => 'NIK wajib diisi',
      'nik.string' => 'NIK harus berupa string',
      'nik.min' => 'NIK tidak boleh lebih dan kurang dari 16 karakter',
      'nik.max' => 'NIK tidak boleh lebih dan kurang dari 16 karakter',
      'nik.unique' => 'NIK sudah terdaftar',
      'jenis_kelamin.required' => 'Jenis Kelamin wajib diisi',
      'jenis_kelamin.in' => 'Jenis Kelamin harus berupa L atau P',
      'tanggal_lahir.required' => 'Tanggal Lahir wajib diisi',
      'tanggal_lahir.date' => 'Tanggal Lahir harus berupa tanggal',
      'no_hp.required' => 'No HP wajib diisi',
      'no_hp.string' => 'No HP harus berupa string',
      'no_hp.max' => 'No HP tidak boleh melebihi 15 karakter',
      'alamat.required' => 'Alamat wajib diisi',
      'alamat.string' => 'Alamat harus berupa string',
      'alamat.max' => 'Alamat tidak boleh melebihi 255 karakter',
      'email_pasien.required' => 'Email Pasien wajib diisi',
      'email_pasien.email' => 'Email Pasien harus berupa email',
      'id_user.exists' => 'User tidak valid',
    ];
  }
}
