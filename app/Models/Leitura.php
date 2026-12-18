<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leitura extends Model
{
    protected $table = 'leituras';

    protected $fillable = ['edificio_id', 'medido_em', 'producao_kw', 'consumo_kw'];

    protected function casts(): array
    {
        return [
            'medido_em' => 'datetime',
            'producao_kw' => 'float',
            'consumo_kw' => 'float',
        ];
    }

    public function edificio()
    {
        return $this->belongsTo(Edificio::class);
    }
}
