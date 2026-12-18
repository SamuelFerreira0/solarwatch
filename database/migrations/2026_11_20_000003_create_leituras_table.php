<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leituras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edificio_id')->constrained()->cascadeOnDelete();
            $table->dateTime('medido_em');
            $table->decimal('producao_kw', 8, 2);
            $table->decimal('consumo_kw', 8, 2);
            $table->timestamps();
            $table->unique(['edificio_id', 'medido_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leituras');
    }
};
