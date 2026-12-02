<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('visits', function (Blueprint $t) {
            $t->id();
            $t->unsignedInteger('nomor_antrean');
            $t->string('nama');
            $t->string('instansi');
            $t->string('no_hp');
            $t->string('kategori');
            $t->foreignId('staff_id')->constrained('staff');
            $t->text('keperluan');
            $t->string('foto');
            $t->string('tanda_tangan');
            $t->dateTime('jam_masuk');
            $t->dateTime('jam_keluar')->nullable();
            $t->string('rating')->nullable(); // puas | cukup | kurang
            $t->timestamps();
            $t->index('jam_masuk');
        });
    }
    public function down(): void { Schema::dropIfExists('visits'); }
};
