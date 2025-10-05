<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movie_posters_tv', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained('movies')->onDelete('cascade');

            // ✅ Posters and images
            $table->string('thumbnail')->nullable();
            $table->string('poster')->nullable();
            $table->string('poster_tv')->nullable();

            // ✅ Trailer details
            $table->enum('trailer_url_type', ['x265', 'Embedded', 'Local', 'URL', 'YouTube', 'HLS', 'Vimeo'])->nullable();
            $table->string('trailer_url')->nullable();
            $table->string('trailer_file')->nullable();
            $table->longText('embed_code')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_posters_tv');
    }
};
