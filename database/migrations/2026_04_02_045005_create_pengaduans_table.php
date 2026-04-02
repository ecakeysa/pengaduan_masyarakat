<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->dateTime('tg_pengaduan');
            $table->string('isi_laporan', 1000);
            $table->string('foto', 255);
            $table->enum('status', ['0', 'proses', 'selesai'])->default('0');
            $table->foreignId('user_id')->constrained('users'); // Relasi ke pengirim
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
