<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campana extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'campanas';

    protected $fillable = [
        'sede_id',
        'nombre',
        'descripcion',
        'tipo',
        'presupuesto',
        'gastado',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'responsable_id',
        'objetivo',
        'notas',
    ];

    protected $casts = [
        'presupuesto' => 'decimal:2',
        'gastado' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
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
     * Relación con responsable
     */
    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    /**
     * Relación con leads
     */
    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    /**
     * Scope para campañas activas
     */
    public function scopeActivas($query)
    {
        return $query->where('estado', 'activa');
    }

    /**
     * Calcular costo por lead
     */
    public function getCostoPorLeadAttribute(): float
    {
        $totalLeads = $this->leads()->count();
        if ($totalLeads === 0) {
            return 0;
        }
        return round($this->gastado / $totalLeads, 2);
    }

    /**
     * Calcular ROI (retorno de inversión)
     */
    public function getRoiAttribute(): float
    {
        $leadsConvertidos = $this->leads()->convertidos()->count();
        $ingresos = $this->leads()
            ->convertidos()
            ->with('cliente.productos', 'cliente.servicios')
            ->get()
            ->sum(function ($lead) {
                $totalProductos = $lead->cliente->productos->sum('pivot.total');
                $totalServicios = $lead->cliente->servicios->sum('pivot.total');
                return $totalProductos + $totalServicios;
            });

        if ($this->gastado == 0) {
            return 0;
        }

        return round((($ingresos - $this->gastado) / $this->gastado) * 100, 2);
    }
}
