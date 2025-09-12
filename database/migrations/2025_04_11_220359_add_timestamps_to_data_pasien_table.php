<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('data_pasien', function (Blueprint $table) {
            if (!Schema::hasColumn('data_pasien', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }

            if (!Schema::hasColumn('data_pasien', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('data_pasien', function (Blueprint $table) {
            if (Schema::hasColumn('data_pasien', 'created_at')) {
                $table->dropColumn('created_at');
            }

            if (Schema::hasColumn('data_pasien', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
