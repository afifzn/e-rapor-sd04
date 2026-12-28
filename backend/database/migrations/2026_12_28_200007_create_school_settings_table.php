<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->string('pemda', 100);
            $table->string('dinas', 150);
            $table->string('nama_sekolah', 100);
            $table->string('npsn', 20);
            $table->text('alamat');
            $table->string('kodepos', 10)->nullable();
            $table->string('kepsek', 100);
            $table->string('nip_kepsek', 30);
            $table->string('tempat_rapor', 60)->nullable();
            $table->string('tanggal_rapor', 60)->nullable();
            $table->string('logo_pemda', 255)->nullable();
            $table->string('logo_sekolah', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_settings');
    }
};
