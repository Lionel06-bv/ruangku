<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruangans', function(Blueprint $table) {
            $table->id();
            $table->foreignId('gedung_id')->constrained()->restrictOnDelete();
            $table->string('kode', 12)->unique();
            $table->string('nama', 80);
            $table->unsignedTinyInteger('lantai');
            $table->unsignedSmallInteger('kapasitas');
            $table->string('tipe', 20);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruangans');
    }
};
