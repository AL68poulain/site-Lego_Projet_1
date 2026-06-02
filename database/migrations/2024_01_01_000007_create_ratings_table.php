<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('lego_set_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('value'); // 1 à 5
            $table->timestamps();
            $table->unique(['user_id', 'lego_set_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
