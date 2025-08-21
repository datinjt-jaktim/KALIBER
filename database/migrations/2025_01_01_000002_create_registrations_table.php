<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nkk')->nullable();
            $table->string('nik')->nullable()->index();
            $table->string('nama')->nullable();
            $table->string('phone')->nullable();
            $table->string('ktp_path')->nullable();
            $table->string('kk_path')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('registrations'); }
};