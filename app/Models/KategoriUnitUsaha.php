<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriUnitUsaha extends Model
{
    protected $table = 'kategori_unit_usaha';

    protected $fillable = [
        'nama',
    ];

    public function unitUsaha(): HasMany
    {
        return $this->hasMany(
            UnitUsaha::class,
            'kategori_id'
        );
    }
}
