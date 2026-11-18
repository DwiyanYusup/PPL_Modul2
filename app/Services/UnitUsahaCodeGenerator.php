<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class UnitUsahaCodeGenerator
{
    public function generate(): string
    {
        return DB::transaction(function () {
            // Ambil kode terakhir dari tabel unit usaha.
            $lastUnitCode = DB::table('unit_usaha')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value('kode_unik');

            // Ambil kode terakhir dari tabel sequence.
            $lastSequenceCode = DB::table('unit_usaha_code_sequences')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->value('kode_unik');

            // Gunakan nomor terbesar dari kedua tabel.
            $unitNumber = $lastUnitCode
                ? (int) substr($lastUnitCode, 5)
                : 0;

            $sequenceNumber = $lastSequenceCode
                ? (int) substr($lastSequenceCode, 5)
                : 0;

            $nextNumber = max($unitNumber, $sequenceNumber) + 1;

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