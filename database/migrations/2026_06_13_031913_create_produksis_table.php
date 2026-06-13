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
         Schema::create('produksis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('barang_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('tanggal_produksi');

            $table->integer('jumlah_produksi');
            $table->integer('jumlah_reject')->default(0);

            $table->enum('shift', [
                'pagi',
                'siang',
                'malam'
            ])->nullable();

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produksis');
    }
};
