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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();

            // 1. Jenis Transaksi (Pemasukan / Pengeluaran)
            $table->enum('jenis_transaksi', ['Pemasukan', 'Pengeluaran']);

            // 2. Kategori Transaksi (Gaji, Orang Membayar Hutang, Membayar Hutang, Belanja, dll)
            $table->string('kategori_transaksi');

            // 3. Foreign Key Opsional (Muncul jika pilih bayar hutang / terima piutang)
            $table->foreignId('piutang_id')->nullable()->constrained('piutangs')->nullOnDelete();
            $table->foreignId('hutang_id')->nullable()->constrained('hutangs')->nullOnDelete();

            // 4. Keterangan
            $table->text('keterangan')->nullable();

            // 5. Tanggal Transaksi
            $table->date('tanggal_transaksi');

            // 6. Jumlah / Nominal Transaksi (Sebaiknya gunakan nama 'nominal' agar tidak rancu dengan total saldo akhir)
            $table->bigInteger('nominal');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
