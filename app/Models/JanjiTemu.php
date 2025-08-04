<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JanjiTemu extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'janji_temu';

    protected $fillable = [
        'id',
        'tanggal',
        'keterangan',
        'status_verif',
        'id_pasien',
        'id_jadwal_dokter',
    ];
}