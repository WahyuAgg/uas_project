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

        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();

            $table->timestamps();
        });


        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->year('release_year')->nullable();
            $table->string('poster_path')->nullable();
            $table->string('director')->nullable();
            $table->unsignedBigInteger('duration')->nullable();
            $table->float('average_rating')->default(0);

            $table->timestamps();
        });

        Schema::create('genre_movie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->onDelete('cascade');
            $table->foreignId('genre_id')->constrained()->onDelete('cascade');

            $table->timestamps();

            $table->unique(['movie_id', 'genre_id']);

        });


        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('review_title');
            $table->text('review_description')->nullable();
            $table->unsignedTinyInteger('rating');

            $table->timestamps();

            $table->unique(['movie_id', 'user_id']);
        });

    }


    /**
     * Batalkan migrasi (hapus tabel)
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('movie_genre');
        Schema::dropIfExists('genres');
        Schema::dropIfExists('movies');

    }
};
