<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Moneda extends Model
{
    protected $table = 'tb_moneda';
    protected $primaryKey = 'tb_moneda_id';
    public $timestamps = false;
}