<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medios_contacto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // WhatsApp, Facebook, Llamada, Email, Referencia, Web, etc.
            $table->string('icono')->nullable(); // Para UI
            $table->string('color', 7)->nullable(); // Hex color
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medios_contacto');
    }
};
