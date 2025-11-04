<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['TMP2346', 'TMP3542', 'TMP2233', 'TMP2235']);
            $table->string('deskripsi');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('alamat');
            $table->integer('nilai'); // 30 - 100
            $table->date('tanggal');
            $table->time('jam');
            $table->boolean('is_alarm')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};