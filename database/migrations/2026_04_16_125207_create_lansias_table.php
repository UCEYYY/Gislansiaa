<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lansias', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->string('nik')->unique();
            $table->text('note')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('menunggu');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('rw')->nullable();
            $table->string('rt')->nullable();
            $table->text('alamat')->nullable();
            $table->string('desa')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('umur')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('nama');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lansias');
    }
};
