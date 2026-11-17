
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_usaha', function (Blueprint $table) {
            $table->id();

            $table->string('kode_unik', 50)->unique();
            $table->string('nama', 150)->unique();
            $table->text('profil')->nullable();

            $table->foreignId('kategori_id')
                ->constrained('kategori_unit_usaha')
                ->restrictOnDelete();

            $table->foreignId('divisi_id')
                ->constrained('divisi')
                ->restrictOnDelete();

            $table->string('status', 20)->default('aktif');

            $table->string('created_by', 64)->nullable();
            $table->string('updated_by', 64)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_usaha');
    }
};
