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
        Schema::create('campanas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('cascade');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['facebook', 'instagram', 'google', 'linkedin', 'tiktok', 'email', 'otro'])->default('facebook');
            $table->decimal('presupuesto', 10, 2)->default(0);
            $table->decimal('gastado', 10, 2)->default(0);
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->enum('estado', ['planificada', 'activa', 'pausada', 'finalizada'])->default('planificada');
            $table->foreignId('responsable_id')->constrained('users');
            $table->string('objetivo')->nullable(); // Ventas, Leads, Awareness, etc.
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campanas');
    }
};
