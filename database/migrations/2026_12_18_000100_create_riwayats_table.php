<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hewan_id')->constrained('hewans')->cascadeOnDelete();
            $table->string('jenis', 30);
            $table->date('tanggal');
            $table->string('klinik', 100)->nullable();
            $table->unsignedInteger('biaya')->nullable();
            $table->text('catatan')->nullable();
            $table->date('tanggal_berikutnya')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayats');
    }
};
