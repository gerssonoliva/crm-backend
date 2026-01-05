<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Niveles del embudo CRM (stages del canvas/kanban)
     */
    public function up(): void
    {
        Schema::create('niveles_crm', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Nuevo, Contactado, Calificado, Propuesta, Negociación, Ganado, Perdido
            $table->text('descripcion')->nullable();
            $table->string('color', 7)->default('#6c757d'); // Hex color para UI
            $table->integer('orden')->default(0); // Para ordenar en el canvas
            $table->boolean('es_inicial')->default(false); // Estado inicial de un lead
            $table->boolean('es_final')->default(false); // Estado final (ganado/perdido)
            $table->enum('tipo', ['activo', 'ganado', 'perdido'])->default('activo');
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveles_crm');
    }
};
