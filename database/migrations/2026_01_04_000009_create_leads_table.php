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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sede_id')->constrained('sedes')->onDelete('cascade');
            $table->string('nombres');
            $table->string('apellidos')->nullable();
            $table->string('empresa')->nullable();
            $table->string('email')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('celular', 20)->nullable();
            $table->foreignId('medio_contacto_id')->constrained('medios_contacto');
            $table->foreignId('nivel_crm_id')->constrained('niveles_crm');
            $table->foreignId('usuario_asignado_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('campana_id')->nullable();
            $table->decimal('valor_estimado', 10, 2)->nullable();
            $table->integer('probabilidad')->default(0); // 0-100%
            $table->date('fecha_esperada_cierre')->nullable();
            $table->text('necesidad')->nullable();
            $table->text('notas')->nullable();
            $table->boolean('convertido')->default(false);
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->timestamp('fecha_conversion')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['nivel_crm_id', 'usuario_asignado_id']);
            $table->index('convertido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
