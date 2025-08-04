<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalDokter extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'jadwal_dokter';
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'jam_awal',
        'jam_akhir',
        'maksimal_pasien',
        'status',
        'id_ruangan',
        'created_at',
        'updated_at',
    ];

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'id');
    }
}
