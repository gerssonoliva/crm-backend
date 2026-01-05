<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuentadeposito extends Model
{
    protected $table = 'tb_cuentadeposito';
    protected $primaryKey = 'tb_cuentadeposito_id';
    public $timestamps = false;
}