<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_dokumen')->unique();
            $table->foreignId('anggota_id')->constrained('anggotas')->onDelete('cascade');
            $table->foreignId('kategori_dokumen_id')->constrained('kategori_dokumens')->onDelete('restrict');
            $table->string('nama_dokumen');
            $table->text('deskripsi')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('ukuran_file')->nullable()->comment('Ukuran file dalam bytes');
            $table->string('tipe_file', 50)->nullable();
            $table->date('tanggal_upload');
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
