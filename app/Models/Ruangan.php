<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ruangan extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'ruangan';
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nama_ruangan',
        'id_dokter',
    ];

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'id');
    }
}