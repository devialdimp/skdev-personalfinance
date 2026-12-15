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
        Schema::create('piutangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjam_id')->constrained()->cascadeOnDelete();
            $table->decimal('nominal_piutang', 15, 2);
            $table->date('tanggal_meminjam');
            $table->date('jatuh_tempo')->nullable();
            $table->bigInteger('sisa_piutang')->default(0);
            $table->string('status');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piutangs');
    }
};
