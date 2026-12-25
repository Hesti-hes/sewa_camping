<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 30)->unique();
            $table->string('nama_pelanggan');
            $table->string('no_whatsapp', 20);
            $table->enum('jenis_jaminan', ['KTP', 'SIM', 'KTM', 'Kartu Pelajar']);
            $table->date('tanggal_ambil');
            $table->date('tanggal_kembali');
            $table->decimal('lama_sewa', 3, 1);
            $table->unsignedInteger('total_harga');
            $table->enum('status', ['dipesan', 'diambil', 'selesai', 'dibatalkan'])->default('dipesan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
