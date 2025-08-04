<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize()
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   */
  public function rules()
  {
  return [
      'name' => 'required|string|max:255',
      'username' => 'required|string|max:255|unique:users,username',
      'password' =>  'required|string|min:8',
      'password_confirmation' => 'required|same:password',
      'nama_pasien' => 'required|string|max:255',
      'nik' => 'required|digits:16',
      'jenis_kelamin' => 'required|in:L,P',
      'tanggal_lahir' => 'required|date',
      'no_hp' => 'required|string|max:15|starts_with:08',
      'alamat' => 'required|string|max:255',
      'email_pasien' => 'required|email',
    ];
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
      'name.required' => 'Nama wajib diisi',
      'name.string' => 'Nama harus berupa string',
      'name.max' => 'Nama tidak boleh melebihi 255 karakter',
      'username.required' => 'Username wajib diisi',
      'username.string' => 'Username harus berupa string',
      'username.max' => 'Username tidak boleh melebihi 255 karakter',
      'username.unique' => 'Username sudah digunakan',
      'password.required' => 'Password wajib diisi',
      'password.string' => 'Password harus berupa string',
      'password.min' => 'Password minimal 8 karakter',
      'password_confirmation.required' => 'Konfirmasi Password wajib diisi',
      'password_confirmation.same' => 'Konfirmasi Password tidak sama dengan Password',
      'nama_pasien.required' => 'Nama Pasien wajib diisi',
      'nama_pasien.string' => 'Nama Pasien harus berupa string',
      'nama_pasien.max' => 'Nama Pasien tidak boleh melebihi 255 karakter',
      'nik.required' => 'NIK wajib diisi',
      'nik.numeric' => 'NIK harus berupa angka',
      'nik.min' => 'NIK tidak boleh lebih dan kurang dari 16 karakter',
      'nik.max' => 'NIK tidak boleh lebih dan kurang dari 16 karakter',
      'jenis_kelamin.required' => 'Jenis Kelamin wajib diisi',
      'jenis_kelamin.in' => 'Jenis Kelamin harus berupa L atau P',
      'tanggal_lahir.required' => 'Tanggal Lahir wajib diisi',
      'tanggal_lahir.date' => 'Tanggal Lahir harus berupa tanggal',
      'no_hp.required' => 'Nomor HP wajib diisi',
      'no_hp.string' => 'Nomor HP harus berupa string',
      'no_hp.max' => 'Nomor HP tidak boleh melebihi 15 karakter',
      'no_hp.starts_with' => 'Nomor HP harus diawali dengan 08',
      'alamat.required' => 'Alamat wajib diisi',
      'alamat.string' => 'Alamat harus berupa string',
      'alamat.max' => 'Alamat tidak boleh melebihi 255 karakter',
      'email_pasien.required' => 'Email Pasien wajib diisi',
      'email_pasien.email' => 'Email Pasien harus berformat email',
    ];
  }
}