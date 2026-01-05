<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leads';

    protected $fillable = [
        'sede_id',
        'nombres',
        'apellidos',
        'empresa',
        'email',
        'telefono',
        'celular',
        'medio_contacto_id',
        'nivel_crm_id',
        'usuario_asignado_id',
        'campana_id',
        'valor_estimado',
        'probabilidad',
        'fecha_esperada_cierre',
        'necesidad',
        'notas',
        'convertido',
        'cliente_id',
        'fecha_conversion',
    ];

    protected $casts = [
        'valor_estimado' => 'decimal:2',
        'probabilidad' => 'integer',
        'fecha_esperada_cierre' => 'date',
        'convertido' => 'boolean',
        'fecha_conversion' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relación con sede
     */
    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    /**
     * Relación con medio de contacto
     */
    public function medioContacto(): BelongsTo
    {
        return $this->belongsTo(MedioContacto::class);
    }

    /**
     * Relación con nivel CRM
     */
    public function nivelCrm(): BelongsTo
    {
        return $this->belongsTo(NivelCrm::class);
    }

    /**
     * Relación con usuario asignado
     */
    public function usuarioAsignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    /**
     * Relación con campaña
     */
    public function campana(): BelongsTo
    {
        return $this->belongsTo(Campana::class);
    }

    /**
     * Relación con cliente (cuando se convierte)
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relación con interacciones (polimórfica)
     */
    public function interacciones(): MorphMany
    {
        return $this->morphMany(Interaccion::class, 'interaccionable')->orderBy('fecha_interaccion', 'desc');
    }

    /**
     * Scope para leads no convertidos
     */
    public function scopeActivos($query)
    {
        return $query->where('convertido', false);
    }

    /**
     * Scope para leads convertidos
     */
    public function scopeConvertidos($query)
    {
        return $query->where('convertido', true);
    }

    /**
     * Scope para leads por nivel
     */
    public function scopePorNivel($query, $nivelId)
    {
        return $query->where('nivel_crm_id', $nivelId);
    }

    /**
     * Accessor para nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres . ' ' . $this->apellidos);
    }

    /**
     * Convertir lead a cliente
     */
    public function convertirACliente(array $datosAdicionales = []): Cliente
    {
        $cliente = Cliente::create(array_merge([
            'sede_id' => $this->sede_id,
            'tipo_documento' => 'DNI',
            'numero_documento' => $datosAdicionales['numero_documento'] ?? 'PENDIENTE',
            'nombres' => $this->nombres,
            'apellidos' => $this->apellidos,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'celular' => $this->celular,
            'usuario_asignado_id' => $this->usuario_asignado_id,
            'notas' => $this->notas,
        ], $datosAdicionales));

        // Actualizar el lead
        $this->update([
            'convertido' => true,
            'cliente_id' => $cliente->id,
            'fecha_conversion' => now(),
        ]);

        // Heredar interacciones
        foreach ($this->interacciones as $interaccion) {
            $cliente->interacciones()->create([
                'tipo' => $interaccion->tipo,
                'asunto' => $interaccion->asunto,
                'descripcion' => $interaccion->descripcion . ' [Heredado del Lead #' . $this->id . ']',
                'usuario_id' => $interaccion->usuario_id,
                'fecha_interaccion' => $interaccion->fecha_interaccion,
                'duracion' => $interaccion->duracion,
                'resultado' => $interaccion->resultado,
            ]);
        }

        return $cliente;
    }
}
