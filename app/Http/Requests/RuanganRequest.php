<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuanganRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   */
  public function authorize()
  {
    if ($this->user()->can('kategori-dokter.create') || $this->user()->can('kategori-dokter.edit')) {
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
    $ruanganId = $this->route('ruangan') ? $this->route('ruangan')->id : null;
    $rules = [
      'nama_ruangan' => 'required|string|unique:ruangan,nama_ruangan',
      'id_dokter' => 'required|exists:dokter,id',
    ];

    if ($this->isMethod('put')) {
      $rules['nama_ruangan'] = 'required|string|unique:ruangan,nama_ruangan,' . $ruanganId;
    }

    return $rules;
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
      'nama_ruangan.required' => 'Nama Ruangan wajib diisi',
      'nama_ruangan.string' => 'Nama Ruangan harus berupa string',
      'nama_ruangan.unique' => 'Nama Ruangan sudah terdaftar',
      'id_dokter.required' => 'Dokter wajib diisi',
      'id_dokter.exists' => 'Dokter tidak terdaftar',
    ];
  }
}