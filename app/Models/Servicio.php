<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'servicios';

    protected $fillable = [
        'sede_id',
        'codigo',
        'nombre',
        'descripcion',
        'categoria',
        'precio',
        'tipo_precio',
        'duracion_estimada',
        'activo',
        'notas',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'duracion_estimada' => 'integer',
        'activo' => 'boolean',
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
     * Relación con clientes (many to many)
     */
    public function clientes(): BelongsToMany
    {
        return $this->belongsToMany(Cliente::class, 'cliente_servicio')
            ->withPivot(['precio', 'descuento', 'total', 'fecha_contratacion', 'fecha_inicio', 'fecha_fin', 'estado', 'notas'])
            ->withTimestamps();
    }

    /**
     * Scope para servicios activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}
