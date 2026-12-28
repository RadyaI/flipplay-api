<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('watched_episodes')->default(0); // progress nonton (series)
            $table->timestamps();

            $table->unique(['media_id', 'user_id']); // 1 media cuma bisa 1x di koleksi user yang sama
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};