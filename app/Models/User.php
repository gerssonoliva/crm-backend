<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
  use HasApiTokens, SoftDeletes;

  protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'status',
    'sede_id',
    'phone',
    'address',
    'dni',
    'photo',
    'last_login_at',
  ];

  protected $hidden = [
    'password',
    'remember_token',
  ];

  protected $casts = [
    'status' => 'boolean',
    'last_login_at' => 'datetime',
    'email_verified_at' => 'datetime',
  ];

  /**
   * Verifica si el usuario está inactivo
   */
  public function isInactive(): bool
  {
    return !$this->status;
  }

  /**
   * Verifica si el usuario es admin
   */
  public function isAdmin(): bool
  {
    return $this->role === 'admin';
  }

  /**
   * Verifica si el usuario es gerente
   */
  public function isGerente(): bool
  {
    return $this->role === 'gerente';
  }

  /**
   * Verifica si el usuario es vendedor
   */
  public function isVendedor(): bool
  {
    return $this->role === 'vendedor';
  }

  // ==================== RELACIONES CRM ====================
  
  /**
   * Relación con sede
   */
  public function sede(): \Illuminate\Database\Eloquent\Relations\BelongsTo
  {
    return $this->belongsTo(Sede::class);
  }

  /**
   * Leads asignados a este usuario
   */
  public function leadsAsignados(): \Illuminate\Database\Eloquent\Relations\HasMany
  {
    return $this->hasMany(Lead::class, 'usuario_asignado_id');
  }

  /**
   * Clientes asignados a este usuario
   */
  public function clientesAsignados(): \Illuminate\Database\Eloquent\Relations\HasMany
  {
    return $this->hasMany(Cliente::class, 'usuario_asignado_id');
  }

  /**
   * Campañas donde es responsable
   */
  public function campanasResponsable(): \Illuminate\Database\Eloquent\Relations\HasMany
  {
    return $this->hasMany(Campana::class, 'responsable_id');
  }

  /**
   * Interacciones registradas por este usuario
   */
  public function interacciones(): \Illuminate\Database\Eloquent\Relations\HasMany
  {
    return $this->hasMany(Interaccion::class, 'usuario_id');
  }

}
