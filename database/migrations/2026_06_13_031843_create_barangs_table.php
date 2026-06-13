<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_barang_id')
                ->constrained('kategori_barangs')
                ->restrictOnDelete();

            $table->foreignId('satuan_id')
                ->constrained('satuans')
                ->restrictOnDelete();

            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            $table->unsignedInteger('stok')->default(0);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
