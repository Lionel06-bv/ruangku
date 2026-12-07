<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas_ruangan', function(Blueprint $table) {
            $table->foreignId('fasilitas_id')->constrained('fasilitas')->cascadeOnDelete();
            $table->foreignId('ruangan_id')->constrained()->cascadeOnDelete();
            $table->primary(['fasilitas_id', 'ruangan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas_ruangan');
    }
};
