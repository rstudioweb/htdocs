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
        Schema::create('movies', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description')->nullable();
    $table->enum('video_upload_type', ['x265','Embedded','Local','URL','YouTube','HLS','Vimeo'])->nullable();
    $table->string('video_url')->nullable();
    $table->string('video_file')->nullable();
    $table->longText('embed_code')->nullable();
    $table->boolean('enable_quality')->default(false);
    $table->boolean('enable_subtitle')->default(false);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};