<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class UnitUsahaCodeGenerator
{
    public function generate(): string
    {
        return DB::transaction(function () {
            $lastCode = DB::table('unit_usaha_code_sequences')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value('kode_unik');

            $lastNumber = $lastCode
                ? (int) substr($lastCode, 5)
                : 0;

            $nextNumber = $lastNumber + 1;

            $newCode = 'UNIT-' . str_pad(
                $nextNumber,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('unit_usaha_code_sequences')->insert([
                'kode_unik' => $newCode,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $newCode;
        });
    }
}