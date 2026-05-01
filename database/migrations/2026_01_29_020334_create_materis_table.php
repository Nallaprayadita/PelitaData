<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
        Schema::table('materis', function (Blueprint $table) {

            // Kalau kolom belum ada, tambahkan
            if (!Schema::hasColumn('materis', 'kategori')) {
                $table->string('kategori')->nullable()->after('judul');
            }

            if (!Schema::hasColumn('materis', 'gambar')) {
                $table->string('gambar')->nullable()->after('deskripsi');
            }

            if (!Schema::hasColumn('materis', 'link_video')) {
                $table->string('link_video')->nullable()->after('file');
            }

        });
    }

    public function down()
    {
        Schema::table('materis', function (Blueprint $table) {

            if (Schema::hasColumn('materis', 'kategori')) {
                $table->dropColumn('kategori');
            }

            if (Schema::hasColumn('materis', 'gambar')) {
                $table->dropColumn('gambar');
            }

            if (Schema::hasColumn('materis', 'link_video')) {
                $table->dropColumn('link_video');
            }

        });
    }

};
