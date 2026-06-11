<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('camiseta_tallas', function (Blueprint $table) {
            $table->enum('talla', ['S', 'M', 'L', 'XL', 'XXL'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('camiseta_tallas', function (Blueprint $table) {
            $table->string('talla', 10)->change();
        });
    }
};
