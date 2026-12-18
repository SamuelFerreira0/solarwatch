<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Edificio extends Model
{
    protected $fillable = ['nome', 'potencia_kwp', 'limite_producao_kw', 'minutos_sem_dados'];

    public function leituras()
    {
        return $this->hasMany(Leitura::class);
    }

    public function alertas()
    {
        return $this->hasMany(Alerta::class);
    }
}
