<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cliente extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clientes';

    protected $fillable = [
        'sede_id',
        'tipo_documento',
        'numero_documento',
        'nombres',
        'apellidos',
        'razon_social',
        'email',
        'telefono',
        'celular',
        'direccion',
        'ciudad',
        'fecha_nacimiento',
        'genero',
        'estado',
        'usuario_asignado_id',
        'notas',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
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
     * Relación con usuario asignado
     */
    public function usuarioAsignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_asignado_id');
    }

    /**
     * Relación con leads (clientes convertidos desde leads)
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Relación con interacciones (polimórfica)
     */
    public function interacciones(): MorphMany
    {
        return $this->morphMany(Interaccion::class, 'interaccionable')->orderBy('fecha_interaccion', 'desc');
    }

    /**
     * Relación con productos contratados
     */
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'cliente_producto')
            ->withPivot(['cantidad', 'precio_unitario', 'descuento', 'total', 'fecha_contratacion', 'estado', 'notas'])
            ->withTimestamps();
    }

    /**
     * Relación con servicios contratados
     */
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'cliente_servicio')
            ->withPivot(['precio', 'descuento', 'total', 'fecha_contratacion', 'fecha_inicio', 'fecha_fin', 'estado', 'notas'])
            ->withTimestamps();
    }

    /**
     * Scope para clientes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    /**
     * Accessor para nombre completo
     */
    public function getNombreCompletoAttribute(): string
    {
        if ($this->tipo_documento === 'RUC') {
            return $this->razon_social ?? $this->nombres;
        }
        return trim($this->nombres . ' ' . $this->apellidos);
    }
}
