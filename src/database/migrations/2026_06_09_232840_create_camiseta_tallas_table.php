<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camiseta_tallas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('camiseta_id')
                  ->constrained('camisetas')
                  ->onDelete('cascade');
            $table->string('talla', 10);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camiseta_tallas');
    }
};
