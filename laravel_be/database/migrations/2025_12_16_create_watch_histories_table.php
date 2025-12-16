<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migrasi (membuat tabel watch_histories)
     */
    public function up(): void
    {
        Schema::create('watch_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('movie_id')->constrained()->onDelete('cascade');
            $table->timestamp('watched_at')->useCurrent(); // kapan ditonton
            $table->unsignedInteger('watch_duration')->nullable(); // durasi menonton (menit)
            $table->boolean('completed')->default(false); // apakah selesai ditonton
            $table->timestamps();

            $table->index(['user_id', 'watched_at']); // untuk query history berdasarkan waktu
        });
    }

    /**
     * Batalkan migrasi (hapus tabel)
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_histories');
    }
};
