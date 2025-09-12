<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('files', function (Blueprint $table) {
            $table->string('original_extension')->nullable(); // 👈 Kolom yang ditambahkan
        });
    }

    public function down()
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn('original_extension');
        });
    }
};

