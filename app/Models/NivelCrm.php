<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NivelCrm extends Model
{
    use HasFactory;

    protected $table = 'niveles_crm';

    protected $fillable = [
        'nombre',
        'descripcion',
        'color',
        'orden',
        'es_inicial',
        'es_final',
        'tipo',
        'activo',
    ];

    protected $casts = [
        'orden' => 'integer',
        'es_inicial' => 'boolean',
        'es_final' => 'boolean',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con leads
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Scope para niveles activos ordenados
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true)->orderBy('orden');
    }

    /**
     * Scope para nivel inicial
     */
    public function scopeInicial($query)
    {
        return $query->where('es_inicial', true)->first();
    }

    /**
     * Scope para niveles del embudo (excluyendo ganado/perdido)
     */
    public function scopeEmbudo($query)
    {
        return $query->where('tipo', 'activo')->where('activo', true)->orderBy('orden');
    }
}
