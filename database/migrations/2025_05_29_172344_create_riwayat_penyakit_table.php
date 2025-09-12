<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riwayat_penyakit', function (Blueprint $table) {
            $table->id();
            $table->string('nik_pasien'); // foreign key ke DataPasien
            $table->date('tanggal')->nullable();
            $table->text('diagnosis')->nullable(); // atau 'riwayat' kalau kamu pakai nama itu
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('nik_pasien')->references('nik')->on('data_pasien')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_penyakit');
    }
};
