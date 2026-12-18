<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alerta extends Model
{
    protected $table = 'alertas';

    protected $fillable = ['edificio_id', 'tipo', 'mensagem', 'resolvido_em'];

    protected function casts(): array
    {
        return ['resolvido_em' => 'datetime'];
    }

    public function edificio()
    {
        return $this->belongsTo(Edificio::class);
    }
}
