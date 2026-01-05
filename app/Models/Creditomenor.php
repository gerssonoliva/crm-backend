<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Creditomenor extends Model
{
  protected $table = 'tb_creditomenor';
  protected $primaryKey = 'tb_credito_id';
  public $timestamps = false; // usamos columnas custom

  // Mapear 'created_at' y 'updated_at' si quieres que Carbon las trate:
  const CREATED_AT = 'tb_credito_reg';
  const UPDATED_AT = 'tb_credito_mod'; // Sólo si realmente las actualizas manualmente.

  protected $fillable = [
    'tb_credito_xac',
    'tb_credito_apr',
    'tb_credito_usureg',
    'tb_credito_usumod',
    'tb_credito_usuapr',
    'tb_cliente_id',
    'tb_cuotatipo_id',
    'tb_moneda_id',
    'tb_credito_tipcam',
    'tb_credito_preaco',
    'tb_credito_int',
    'tb_credito_numcuo',
    'tb_credito_numcuomax',
    'tb_credito_linapr',
    'tb_representante_id',
    'tb_cuentadeposito_id',
    'tb_credito_pla',
    'tb_credito_comdes',
    'tb_credito_obs',
    'tb_credito_feccre',
    'tb_credito_fecdes',
    'tb_credito_fecliq',
    'tb_credito_fecfac',
    'tb_credito_webref',
    'tb_credito_fecact',
    'tb_credito_estact',
    'tb_credito_fecrem',
    'tb_credito_monliq',
    'tb_credito_est',
    'tb_credito_his',
    'tb_empresa_id',
    'tb_credito_reporte',
    'tb_credito_porcentaje',
    'tb_credito_score',
    'tb_credito_semaforo',
    'tb_credito_gcapr'
  ];

  // belongsTo hacia entidades maestras (FK en esta tabla → PK en tabla referida)
  public function cliente(): BelongsTo
  {
      return $this->belongsTo(Cliente::class, 'tb_cliente_id', 'tb_cliente_id');
  }

  public function cuotatipo(): BelongsTo
  {
      return $this->belongsTo(Cuotatipo::class, 'tb_cuotatipo_id', 'tb_cuotatipo_id');
  }

  public function moneda(): BelongsTo
  {
      return $this->belongsTo(Moneda::class, 'tb_moneda_id', 'tb_moneda_id');
  }

  public function representante(): BelongsTo
  {
      return $this->belongsTo(Representante::class, 'tb_representante_id', 'tb_representante_id');
  }

  public function cuentadeposito(): BelongsTo
  {
      return $this->belongsTo(Cuentadeposito::class, 'tb_cuentadeposito_id', 'tb_cuentadeposito_id');
  }

  public function empresa(): BelongsTo
  {
      return $this->belongsTo(Empresa::class, 'tb_empresa_id', 'tb_empresa_id');
  }

  // ¿Está activo o inactivo?
  public function isInactive(): bool
  {
    return $this->tb_credito_xac === 1;
  }

}
