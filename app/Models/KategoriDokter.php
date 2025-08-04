<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KategoriDokter extends Model
{
  use HasFactory;
  protected $primaryKey = 'id';
  protected $keyType = 'string';
  protected $table = 'kategori_dokter';

  protected $fillable = [
    'id',
    'kategori_dokter',
  ];
}
