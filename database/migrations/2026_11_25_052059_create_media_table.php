<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('type'); // series atau movie
            $table->string('genre');
            $table->unsignedSmallInteger('release_year');
            $table->unsignedSmallInteger('total_episodes')->nullable(); // khusus series
            $table->unsignedSmallInteger('duration_minutes')->nullable(); // khusus movie
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};