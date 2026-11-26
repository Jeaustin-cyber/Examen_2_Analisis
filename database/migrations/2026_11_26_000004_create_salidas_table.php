<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            // Composición Tour ◆— Salida: no existe sin su tour y se borra con él
            $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
            // Salida —> Guia (0..1): el guía es opcional
            $table->foreignId('guia_id')->nullable()->constrained('guias')->nullOnDelete();
            $table->dateTime('fecha');
            $table->unsignedInteger('cuposDisponibles');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};