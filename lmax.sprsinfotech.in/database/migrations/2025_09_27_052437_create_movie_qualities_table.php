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
        Schema::create('movie_qualities', function (Blueprint $table) {
    $table->id();
    $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
    $table->enum('video_upload_type', ['x265','Embedded','Local','URL','YouTube','HLS','Vimeo']);
    $table->string('quality'); // e.g. 480p, 720p
    $table->string('video_url')->nullable();
    $table->string('video_file')->nullable();
    $table->longText('embed_code')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movie_qualities');
    }
};