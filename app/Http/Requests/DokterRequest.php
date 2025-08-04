<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokterRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize()
  {
    if ($this->user()->can('dokter.create') || $this->user()->can('dokter.edit')) {
      return true;
    } else {
      return false;
    }
  }

  /**
   * Get the validation rules that apply to the request
   */
  public function rules()
  {
    $dokterId = $this->route('dokter') ? $this->route('dokter')->id : null;
    $rules = [
      'nama_dokter' => 'required|string|unique:dokter,nama_dokter',
      'deskripsi' => 'required|string',
      'id_kategori_dokter' => 'required|exists:kategori_dokter,id',
      'id_user' => 'nullable|exists:users,id',
    ];

    if ($this->isMethod('put')) {
      $rules['nama_dokter'] = 'required|string|unique:dokter,nama_dokter,' . $dokterId;
    }

    return $rules;
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
      'nama_dokter.required' => 'Nama Dokter wajib diisi',
      'nama_dokter.string' => 'Nama Dokter harus berupa string',
      'nama_dokter.unique' => 'Nama Dokter sudah terdaftar',
      'deskripsi.required' => 'Deskripsi wajib diisi',
      'deskripsi.string' => 'Deskripsi harus berupa string',
      'id_kategori_dokter.required' => 'Kategori Dokter wajib diisi',
      'id_kategori_dokter.exists' => 'Kategori Dokter tidak valid',
      'id_user.exists' => 'User tidak valid',
    ];
  }
}