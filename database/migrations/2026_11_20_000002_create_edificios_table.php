<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('edificios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->decimal('potencia_kwp', 6, 2)->default(15);
            $table->decimal('limite_producao_kw', 6, 2)->default(1);
            $table->unsignedInteger('minutos_sem_dados')->default(30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('edificios');
    }
};
