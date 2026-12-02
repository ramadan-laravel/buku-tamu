<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('staff', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('jabatan')->nullable();   // Kepala Sekolah, Guru, TU
            $t->string('whatsapp')->nullable();  // format 62812xxxx
            $t->string('email')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('staff'); }
};
