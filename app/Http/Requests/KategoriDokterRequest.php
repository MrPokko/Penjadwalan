<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KategoriDokterRequest extends FormRequest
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
    $kategoriDokterId = $this->route('kategori_dokter') ? $this->route('kategori_dokter')->id : null;
    $rules = [
      'kategori_dokter' => 'required|string|unique:kategori_dokter,kategori_dokter',
    ];

    if ($this->isMethod('put')) {
      $rules['kategori_dokter'] = 'required|string|unique:kategori_dokter,kategori_dokter,' . $kategoriDokterId;
    }

    return $rules;
  }

  /**
   * Get the error messages for the defined validation rules.
   */
  public function messages()
  {
    return [
      'kategori_dokter.required' => 'Kategori Dokter wajib diisi',
      'kategori_dokter.string' => 'Kategori Dokter harus berupa string',
      'kategori_dokter.unique' => 'Kategori Dokter sudah terdaftar',
    ];
  }
}