<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migrasi (membuat tabel images)
     */
    public function up(): void
    {

Schema::create('favorites', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('movie_id')->constrained()->onDelete('cascade');
    $table->text('notes')->nullable(); // catatan personal user
    $table->timestamps();
    
    $table->unique(['user_id', 'movie_id']); // 1 user, 1 movie
});

    }


    /**
     * Batalkan migrasi (hapus tabel)
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');

    }
};
