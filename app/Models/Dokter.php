<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokter extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    protected $table = 'dokter';

    protected $fillable = [
        'id',
        'nama_dokter',
        'id_kategori_dokter',
        'id_user',
        'deskripsi',
        'created_at',
        'updated_at',
    ];
}
