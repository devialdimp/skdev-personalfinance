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
        Schema::create('hutangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pinjaman');
            $table->string('jenis');
            $table->decimal('nominal_hutang', 15, 2);
            $table->decimal('cicilan', 15, 2)->nullable()->comment('Cicilan per bulan');
            $table->date('tanggal_pinjam');
            $table->date('jatuh_tempo')->nullable();
            $table->bigInteger('sisa_hutang')->default(0);
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hutangs');
    }
};
