<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pemilih', function (Blueprint $table) {
            $table->id();
            $table->string('nkk')->nullable();
            $table->string('nik')->nullable()->index();
            $table->string('nama')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('sts_kawin')->nullable();
            $table->string('kelamin')->nullable();
            $table->string('alamat')->nullable();
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();
            $table->string('disabilitas')->nullable();
            $table->string('ektp')->nullable();
            $table->string('keterangan')->nullable();
            $table->string('sumber')->nullable();
            $table->string('tps')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pemilih'); }
};