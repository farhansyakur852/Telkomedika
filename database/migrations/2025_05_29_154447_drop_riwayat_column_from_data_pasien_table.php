<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropRiwayatColumnFromDataPasienTable extends Migration
{
    public function up()
    {
        Schema::table('data_pasien', function (Blueprint $table) {
            $table->dropColumn('riwayat');
        });
    }

    public function down()
    {
        Schema::table('data_pasien', function (Blueprint $table) {
            $table->text('riwayat')->nullable(); // Sesuaikan tipe data aslinya
        });
    }
}
