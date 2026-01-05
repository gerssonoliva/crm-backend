<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Interaccion extends Model
{
    use HasFactory;

    protected $table = 'interacciones';

    protected $fillable = [
        'interaccionable_type',
        'interaccionable_id',
        'tipo',
        'asunto',
        'descripcion',
        'usuario_id',
        'fecha_interaccion',
        'duracion',
        'resultado',
        'fecha_seguimiento',
    ];

    protected $casts = [
        'fecha_interaccion' => 'datetime',
        'fecha_seguimiento' => 'datetime',
        'duracion' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación polimórfica (Lead o Cliente)
     */
    public function interaccionable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Relación con usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para interacciones con seguimiento pendiente
     */
    public function scopePendientesSeguimiento($query)
    {
        return $query->whereNotNull('fecha_seguimiento')
            ->where('fecha_seguimiento', '>=', now())
            ->orderBy('fecha_seguimiento');
    }
}
