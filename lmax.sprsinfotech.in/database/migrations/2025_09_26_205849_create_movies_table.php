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
            $table->string('name');
            $table->text('description');
            $table->string('thumbnail_url')->nullable();
            $table->string('poster_url')->nullable();
            $table->string('poster_tv_url')->nullable();
            $table->enum('trailer_type', ['x265','Embedded','Local','URL','YouTube','HLS','Vimeo'])->nullable();
            $table->string('trailer_url')->nullable();
            $table->string('trailer_file')->nullable();
            $table->text('trailer_embed')->nullable();
            $table->enum('access', ['paid','free','pay-per-view'])->default('paid');
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('purchase_type', ['rental','onetime'])->nullable();
            $table->integer('access_duration')->nullable();
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->boolean('status')->default(1);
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