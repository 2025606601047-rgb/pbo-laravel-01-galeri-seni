<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('artworks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artist_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type'); // painting | sculpture
            $table->unsignedSmallInteger('year');
            $table->decimal('starting_price', 15, 2);
            $table->decimal('width_cm', 8, 2)->nullable();
            $table->decimal('height_cm', 8, 2)->nullable();
            $table->string('medium')->nullable();
            $table->decimal('weight_kg', 8, 2)->nullable();
            $table->string('material')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('available'); // available | in_auction | sold
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
