<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Historial de interacciones con leads/clientes
     */
    public function up(): void
    {
        Schema::create('interacciones', function (Blueprint $table) {
            $table->id();
            $table->morphs('interaccionable'); // lead_id o cliente_id
            $table->enum('tipo', ['llamada', 'email', 'reunion', 'whatsapp', 'nota', 'cambio_estado'])->default('nota');
            $table->string('asunto')->nullable();
            $table->text('descripcion');
            $table->foreignId('usuario_id')->constrained('users');
            $table->timestamp('fecha_interaccion')->useCurrent();
            $table->integer('duracion')->nullable(); // En minutos
            $table->enum('resultado', ['exitoso', 'pendiente', 'sin_respuesta', 'otro'])->nullable();
            $table->timestamp('fecha_seguimiento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interacciones');
    }
};
