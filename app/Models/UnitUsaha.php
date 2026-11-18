<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnitUsaha extends Model
{
    protected $table = 'unit_usaha';

    protected $fillable = [
        'kode_unik',
        'nama',
        'profil',
        'kategori_id',
        'divisi_id',
        'status',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            KategoriUnitUsaha::class,
            'kategori_id'
        );
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(
            Divisi::class,
            'divisi_id'
        );
    }
}
