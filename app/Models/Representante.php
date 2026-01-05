<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Representante extends Model
{
    protected $table = 'tb_representante';
    protected $primaryKey = 'tb_representante_id';
    public $timestamps = false;
}